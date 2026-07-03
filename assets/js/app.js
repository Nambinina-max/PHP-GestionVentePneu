/**
 * ============================================================
 * GVP — Gestion de Vente de Pneu
 * Fichier : assets/js/app.js
 * Rôle    : Frontend JS — communique avec api.php via fetch()
 * ============================================================
 */

const API = 'api.php';

/* ============================================================
   UTILITAIRES
   ============================================================ */
const fmt = {
  money: n => Number(n || 0).toLocaleString('fr-FR') + ' Ar',
  date:  d => d ? new Date(d + 'T00:00').toLocaleDateString('fr-FR') : '—',
};

async function apiFetch(action, params = {}, method = 'GET') {
  try {
    let url  = `${API}?action=${action}`;
    const opts = { method };
    if (method === 'GET') {
      Object.entries(params).forEach(([k, v]) => url += `&${encodeURIComponent(k)}=${encodeURIComponent(v)}`);
    } else {
      opts.headers = { 'Content-Type': 'application/json' };
      opts.body    = JSON.stringify(params);
    }
    const res  = await fetch(url, opts);
    const json = await res.json();
    return json;
  } catch (e) {
    return { success: false, message: 'Erreur réseau : ' + e.message };
  }
}

function toast(msg, type = 'success') {
  const icons = { success: '✅', danger: '❌', warning: '⚠️', info: 'ℹ️' };
  const c = document.getElementById('toast-container');
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<span style="font-size:17px">${icons[type]||'ℹ️'}</span><span>${msg}</span>`;
  c.appendChild(t);
  setTimeout(() => t.style.opacity = '0', 3200);
  setTimeout(() => t.remove(), 3600);
}

const charts = {};
function destroyChart(id) {
  if (charts[id]) { charts[id].destroy(); delete charts[id]; }
}

/* ============================================================
   NAVIGATION
   ============================================================ */
function navigate(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  const pageEl = document.getElementById('page-' + page);
  if (pageEl) pageEl.classList.add('active');
  const navEl = document.querySelector(`[data-page="${page}"]`);
  if (navEl) navEl.classList.add('active');
  const titles = {
    dashboard: 'TABLEAU DE BORD', produits: 'PRODUITS',
    clients: 'CLIENTS', ventes: 'VENTES & FACTURES',
    stock: 'GESTION DU STOCK', rapports: 'RAPPORTS'
  };
  document.getElementById('topbar-title').textContent = titles[page] || '';
  switch (page) {
    case 'dashboard': loadDashboard(); break;
    case 'produits':  loadProduits();  break;
    case 'clients':   loadClients();   break;
    case 'ventes':    loadVentes();    break;
    case 'stock':     loadStock();     break;
    case 'rapports':  loadRapports();  break;
  }
}

/* ============================================================
   MODAL HELPERS
   ============================================================ */
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}

/* ============================================================
   DASHBOARD
   ============================================================ */
async function loadDashboard() {
  const r = await apiFetch('dashboard_stats');
  if (r.success) {
    const d = r.data;
    document.getElementById('stat-ca').textContent      = fmt.money(d.ca);
    document.getElementById('stat-ventes').textContent  = d.nb_ventes;
    document.getElementById('stat-clients').textContent = d.nb_clients;
    document.getElementById('stat-alertes').textContent = d.alertes;
    if (d.alertes > 0) {
      document.getElementById('stat-alertes-sub').textContent = `↓ ${d.alertes} produit(s) à réapprovisionner`;
    }
  }
  await Promise.all([
    renderChartMensuel(),
    renderChartTypes(),
    renderRecentVentes(),
    renderAlertesStock(),
    updateStockBadge(),
  ]);
}

async function renderChartMensuel() {
  destroyChart('chartMensuel');
  const r = await apiFetch('ventes_mensuelles');
  if (!r.success) return;
  const annee = new Date().getFullYear();
  document.getElementById('chart-year-label').textContent = annee;
  const mois = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
  const ctx  = document.getElementById('chartMensuel').getContext('2d');
  charts['chartMensuel'] = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: mois,
      datasets: [
        {
          label: 'CA (Ar)', data: r.data,
          backgroundColor: 'rgba(240,165,0,0.75)',
          borderRadius: 6, borderSkipped: false,
          borderColor: 'rgba(240,165,0,0.9)', borderWidth: 1,
        },
        {
          label: 'Tendance', data: r.data, type: 'line',
          borderColor: '#f0f2f7', borderWidth: 2,
          tension: 0.4, pointBackgroundColor: '#f0f2f7',
          pointRadius: 3, fill: false,
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { labels: { color: '#8b96b0', font: { family: 'Outfit', size: 12 } } }
      },
      scales: {
        y: {
          grid: { color: 'rgba(78,95,128,0.20)' },
          ticks: { color: '#5a6580', callback: v => (v/1000).toFixed(0) + 'k' }
        },
        x: { grid: { display: false }, ticks: { color: '#5a6580' } }
      }
    }
  });
}

async function renderChartTypes() {
  destroyChart('chartTypes');
  const r = await apiFetch('stock_par_type');
  if (!r.success || !r.data.length) return;
  const ctx = document.getElementById('chartTypes').getContext('2d');
  charts['chartTypes'] = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: r.data.map(x => x.type_pneu),
      datasets: [{ data: r.data.map(x => +x.total),
        backgroundColor: ['#f0a500','#3b82f6','#22c55e','#ef4444'],
        borderWidth: 3, borderColor: '#141720' }]
    },
    options: {
      responsive: true, cutout: '62%',
      plugins: {
        legend: { position: 'bottom', labels: { color: '#8b96b0', padding: 14, font: { family: 'Outfit', size: 12 } } }
      }
    }
  });
}

async function renderRecentVentes() {
  const r = await apiFetch('list_ventes', { search: '' });
  if (!r.success) return;
  const tbody = document.getElementById('recent-ventes-tbody');
  const ventes = r.data.slice(0, 6);
  if (!ventes.length) {
    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:24px">Aucune vente</td></tr>';
    return;
  }
  tbody.innerHTML = ventes.map(v => {
    const bCls = v.statut === 'Payée' ? 'badge-success' : v.statut === 'En attente' ? 'badge-warning' : 'badge-danger';
    return `<tr>
      <td class="mono" style="color:var(--gold);font-size:12px">${v.ref_facture}</td>
      <td style="font-weight:600">${v.client_nom}</td>
      <td style="color:var(--text-muted);font-size:12px">${fmt.date(v.date_vente)}</td>
      <td class="mono" style="font-weight:700">${fmt.money(v.montant_total)}</td>
      <td><span class="badge ${bCls}">${v.statut}</span></td>
      <td><button class="btn btn-ghost btn-xs" onclick="voirVente(${v.id})">👁 Voir</button></td>
    </tr>`;
  }).join('');
}

async function renderAlertesStock() {
  const r  = await apiFetch('alertes_stock');
  const el = document.getElementById('stock-alerts');
  if (!r.success || !r.data.length) {
    el.innerHTML = '<div class="alert alert-success" style="margin:0"><span>✅</span><span>Tous les stocks sont à niveau.</span></div>';
    return;
  }
  el.innerHTML = r.data.map(p => `
    <div class="alert ${p.stock == 0 ? 'alert-danger' : 'alert-warning'}" style="margin-bottom:8px">
      <span>${p.stock == 0 ? '🔴' : '🟡'}</span>
      <div style="flex:1">
        <div style="font-weight:700">${p.marque} ${p.modele} <span style="font-size:11px;color:inherit;opacity:.7">${p.dimension}</span></div>
        <div style="font-size:11px;margin-top:2px">Stock actuel : <strong>${p.stock}</strong> / Min : ${p.stock_min}</div>
      </div>
      <button class="btn btn-gold btn-xs" onclick="navigate('stock')">Réappro.</button>
    </div>`).join('');
}

async function updateStockBadge() {
  const r = await apiFetch('alertes_stock');
  const b = document.getElementById('stock-badge');
  if (b && r.success) {
    if (r.data.length > 0) { b.style.display = ''; b.textContent = r.data.length; }
    else b.style.display = 'none';
  }
}

/* ============================================================
   PRODUITS
   ============================================================ */
async function loadProduits(search = '') {
  const r = await apiFetch('list_produits', { search });
  const tbody = document.getElementById('produits-tbody');
  if (!r.success || !r.data.length) {
    tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;color:var(--text-muted);padding:32px">${r.success ? 'Aucun produit trouvé' : '⚠️ ' + r.message}</td></tr>`;
    return;
  }
  tbody.innerHTML = r.data.map(p => {
    const stkCls = p.stock == 0 ? 'badge-danger' : +p.stock <= +p.stock_min ? 'badge-warning' : 'badge-success';
    const stkTxt = p.stock == 0 ? 'Rupture' : +p.stock <= +p.stock_min ? 'Faible' : 'OK';
    const margin = p.prix_vente > 0 ? Math.round(((p.prix_vente - p.prix_achat) / p.prix_vente) * 100) : 0;
    return `<tr>
      <td class="mono" style=";font-weight:600;font-size:12px">${p.ref}</td>
      <td style="font-weight:700">${p.marque}</td>
      <td>${p.modele}</td>
      <td class="mono" style="font-size:12px">${p.dimension}</td>
      <td><span class="badge badge-info">${p.type_pneu}</span></td>
      <td class="mono" style="color:var(--text-muted)">${fmt.money(p.prix_achat)}</td>
      <td class="mono" style="font-weight:700">${fmt.money(p.prix_vente)} <small style="color:var(--success);font-size:10px">+${margin}%</small></td>
      <td>
        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-weight:700;font-family:var(--font-mono)">${p.stock}</span>
          <span class="badge ${stkCls}">${stkTxt}</span>
        </div>
      </td>
      <td>
        <div style="display:flex;gap:5px">
          <button class="btn btn-ghost btn-xs" onclick="editProduit(${p.id})">✏️</button>
          <button class="btn btn-danger btn-xs" onclick="deleteProduit(${p.id}, '${p.marque} ${p.modele}')">🗑️</button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

function openModalProduit(p = null) {
  const isEdit = !!p;
  document.getElementById('modal-produit-title').textContent = isEdit ? 'MODIFIER PRODUIT' : 'NOUVEAU PRODUIT';
  ['id','ref','marque','modele','dimension','prix_achat','prix_vente','stock','stock_min','fournisseur'].forEach(k => {
    const el = document.getElementById('fp-' + k);
    if (el) el.value = p?.[k] ?? '';
  });
  document.getElementById('fp-type_pneu').value = p?.type_pneu || 'Été';
  document.getElementById('modal-produit').classList.add('open');
}

async function editProduit(id) {
  const r = await apiFetch('get_produit', { id });
  if (r.success) openModalProduit(r.data);
  else toast(r.message, 'danger');
}

async function saveProduit() {
  const id = document.getElementById('fp-id').value;
  const data = {
    id,
    ref:         document.getElementById('fp-ref').value.trim(),
    marque:      document.getElementById('fp-marque').value.trim(),
    modele:      document.getElementById('fp-modele').value.trim(),
    dimension:   document.getElementById('fp-dimension').value.trim(),
    type_pneu:   document.getElementById('fp-type_pneu').value,
    prix_achat:  document.getElementById('fp-prix_achat').value,
    prix_vente:  document.getElementById('fp-prix_vente').value,
    stock:       document.getElementById('fp-stock').value,
    stock_min:   document.getElementById('fp-stock_min').value,
    fournisseur: document.getElementById('fp-fournisseur').value.trim(),
  };
  if (!data.ref || !data.marque || !data.modele) {
    toast('Référence, marque et modèle sont requis.', 'warning'); return;
  }
  const r = await apiFetch(id ? 'update_produit' : 'add_produit', data, 'POST');
  if (r.success) { toast(r.message); closeModal('modal-produit'); loadProduits(); updateStockBadge(); }
  else toast(r.message, 'danger');
}

async function deleteProduit(id, nom) {
  if (!confirm(`Supprimer "${nom}" ?\n\nCette action est irréversible.`)) return;
  const r = await apiFetch('delete_produit', { id }, 'POST');
  if (r.success) { toast(r.message); loadProduits(); }
  else toast(r.message, 'danger');
}

/* ============================================================
   CLIENTS
   ============================================================ */
async function loadClients(search = '') {
  const r = await apiFetch('list_clients', { search });
  const tbody = document.getElementById('clients-tbody');
  if (!r.success || !r.data.length) {
    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:32px">${r.success ? 'Aucun client trouvé' : '⚠️ ' + r.message}</td></tr>`;
    return;
  }
  tbody.innerHTML = r.data.map(c => `<tr>
    <td style="font-weight:700">${c.nom}</td>
    <td class="mono" style="font-size:12px">${c.tel}</td>
    <td style="color:var(--text-muted);font-size:12px">${c.email || '—'}</td>
    <td style="color:var(--text-muted);font-size:12px">${c.adresse || '—'}</td>
    <td><span class="badge ${c.type_client === 'Professionnel' ? 'badge-info' : 'badge-muted'}">${c.type_client}</span></td>
    <td class="mono" style="text-align:center">${c.nb_commandes}</td>
    <td class="mono" style="font-weight:700;">${fmt.money(c.ca_total)}</td>
    <td>
      <div style="display:flex;gap:5px">
        <button class="btn btn-ghost btn-xs" onclick="editClient(${c.id})">✏️</button>
        <button class="btn btn-danger btn-xs" onclick="deleteClient(${c.id}, '${c.nom}')">🗑️</button>
      </div>
    </td>
  </tr>`).join('');
}

function openModalClient(c = null) {
  document.getElementById('modal-client-title').textContent = c ? 'MODIFIER CLIENT' : 'NOUVEAU CLIENT';
  ['id','nom','tel','email','adresse'].forEach(k => {
    const el = document.getElementById('fc-' + k);
    if (el) el.value = c?.[k] ?? '';
  });
  document.getElementById('fc-type_client').value = c?.type_client || 'Particulier';
  document.getElementById('modal-client').classList.add('open');
}

async function editClient(id) {
  const r = await apiFetch('get_client', { id });
  if (r.success) openModalClient(r.data);
  else toast(r.message, 'danger');
}

async function saveClient() {
  const data = {
    id:          document.getElementById('fc-id').value,
    nom:         document.getElementById('fc-nom').value.trim(),
    tel:         document.getElementById('fc-tel').value.trim(),
    email:       document.getElementById('fc-email').value.trim(),
    adresse:     document.getElementById('fc-adresse').value.trim(),
    type_client: document.getElementById('fc-type_client').value,
  };
  if (!data.nom || !data.tel) { toast('Nom et téléphone sont requis.', 'warning'); return; }
  const r = await apiFetch(data.id ? 'update_client' : 'add_client', data, 'POST');
  if (r.success) { toast(r.message); closeModal('modal-client'); loadClients(); }
  else toast(r.message, 'danger');
}

async function deleteClient(id, nom) {
  if (!confirm(`Supprimer le client "${nom}" ?`)) return;
  const r = await apiFetch('delete_client', { id }, 'POST');
  if (r.success) { toast(r.message); loadClients(); }
  else toast(r.message, 'danger');
}

/* ============================================================
   VENTES
   ============================================================ */
let venteLignes = [];
let produitsList = [];

async function loadVentes(search = '') {
  const r = await apiFetch('list_ventes', { search });
  const tbody = document.getElementById('ventes-tbody');
  if (!r.success || !r.data.length) {
    tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;color:var(--text-muted);padding:32px">${r.success ? 'Aucune vente' : '⚠️ ' + r.message}</td></tr>`;
    return;
  }
  tbody.innerHTML = r.data.map(v => {
    const bCls = v.statut === 'Payée' ? 'badge-success' : v.statut === 'En attente' ? 'badge-warning' : 'badge-danger';
    return `<tr>
      <td class="mono" style="color:font-weight:600;font-size:12px">${v.ref_facture}</td>
      <td style="font-weight:600">${v.client_nom}</td>
      <td style="color:var(--text-muted);font-size:12px">${fmt.date(v.date_vente)}</td>
      <td class="mono" style="text-align:center">${v.nb_pneus}</td>
      <td style="color:var(--text-muted);font-size:12px">${+v.remise > 0 ? v.remise + ' %' : '—'}</td>
      <td class="mono" style="font-weight:700;">${fmt.money(v.montant_total)}</td>
      <td style="font-size:12px">${v.paiement}</td>
      <td><span class="badge ${bCls}">${v.statut}</span></td>
      <td>
        <div style="display:flex;gap:4px;flex-wrap:wrap">
          <button class="btn btn-ghost btn-xs" onclick="voirVente(${v.id})">👁 Voir</button>
          ${v.statut !== 'Payée' ? `<button class="btn btn-success btn-xs" onclick="marquerPayee(${v.id})">✅</button>` : ''}
          <button class="btn btn-danger btn-xs" onclick="deleteVente(${v.id}, '${v.ref_facture}')">🗑️</button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

async function openModalVente() {
  venteLignes = [];
  const [rc, rp] = await Promise.all([apiFetch('list_clients'), apiFetch('list_produits')]);
  produitsList = rp.data || [];

  // Clients
  const selC = document.getElementById('fv-client');
  selC.innerHTML = '<option value="">— Sélectionner —</option>';
  (rc.data || []).forEach(c => selC.add(new Option(`${c.nom} (${c.type_client})`, c.id)));

  // Produits
  const selP = document.getElementById('fv-produit');
  selP.innerHTML = '<option value="">— Choisir un pneu —</option>';
  produitsList.forEach(p => {
    const lbl = `${p.marque} ${p.modele} ${p.dimension} — ${fmt.money(p.prix_vente)} | Stock: ${p.stock}`;
    selP.add(new Option(lbl, p.id));
  });

  document.getElementById('fv-date').value     = new Date().toISOString().split('T')[0];
  document.getElementById('fv-remise').value   = '0';
  document.getElementById('fv-paiement').value = 'Espèces';
  document.getElementById('fv-statut').value   = 'Payée';
  renderLignes();
  document.getElementById('modal-vente').classList.add('open');
}

function addLigneVente() {
  const pid = parseInt(document.getElementById('fv-produit').value);
  const qte = parseInt(document.getElementById('fv-qte').value);
  if (!pid || !qte || qte < 1) { toast('Sélectionnez un produit et une quantité valide.', 'warning'); return; }
  const p = produitsList.find(x => +x.id === pid);
  if (!p) return;
  const existing = venteLignes.find(l => +l.produit_id === pid);
  if (existing) existing.quantite += qte;
  else venteLignes.push({ produit_id: pid, quantite: qte, prix_unitaire: parseFloat(p.prix_vente), marque: p.marque, modele: p.modele, dimension: p.dimension });
  renderLignes();
}

function removeLigne(i) { venteLignes.splice(i, 1); renderLignes(); }

function renderLignes() {
  const tbody  = document.getElementById('vente-lignes-tbody');
  const remise = parseFloat(document.getElementById('fv-remise')?.value || 0);
  if (!venteLignes.length) {
    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:16px;font-size:12px">Aucun produit ajouté</td></tr>';
    document.getElementById('vente-total').textContent = '0 Ar'; return;
  }
  tbody.innerHTML = venteLignes.map((l, i) => `<tr>
    <td style="font-weight:600">${l.marque} ${l.modele}</td>
    <td class="mono" style="font-size:11px;color:var(--text-muted)">${l.dimension}</td>
    <td><input type="number" class="form-control" style="width:58px;padding:4px 8px;font-size:12px"
         value="${l.quantite}" min="1" onchange="venteLignes[${i}].quantite=+this.value;renderLignes()"></td>
    <td class="mono" style="font-size:12px">${fmt.money(l.prix_unitaire)}</td>
    <td class="mono" style="font-weight:700;">${fmt.money(l.quantite * l.prix_unitaire)}</td>
    <td><button class="btn btn-danger btn-xs" onclick="removeLigne(${i})">✕</button></td>
  </tr>`).join('');
  const sub   = venteLignes.reduce((s, l) => s + l.quantite * l.prix_unitaire, 0);
  const total = sub * (1 - remise / 100);
  document.getElementById('vente-total').textContent = fmt.money(total);
}

async function saveVente() {
  const data = {
    client_id:  document.getElementById('fv-client').value,
    date_vente: document.getElementById('fv-date').value,
    remise:     document.getElementById('fv-remise').value,
    paiement:   document.getElementById('fv-paiement').value,
    statut:     document.getElementById('fv-statut').value,
    lignes:     venteLignes,
  };
  if (!data.client_id) { toast('Veuillez sélectionner un client.', 'warning'); return; }
  if (!data.lignes.length) { toast('Ajoutez au moins un produit.', 'warning'); return; }
  const r = await apiFetch('add_vente', data, 'POST');
  if (r.success) {
    toast(`Vente ${r.ref} enregistrée ! 🎉`);
    closeModal('modal-vente');
    loadVentes();
    updateStockBadge();
  } else toast(r.message, 'danger');
}

async function voirVente(id) {
  const r = await apiFetch('get_vente', { id });
  if (!r.success) { toast(r.message, 'danger'); return; }
  const v   = r.data;
  const sub = v.lignes.reduce((s, l) => s + l.quantite * l.prix_unitaire, 0);
  const total = sub * (1 - v.remise / 100);
  const bCls  = v.statut === 'Payée' ? 'badge-success' : v.statut === 'En attente' ? 'badge-warning' : 'badge-danger';

  document.getElementById('facture-content').innerHTML = `
    <div style="border:1px solid var(--border);border-radius:10px;overflow:hidden">
      <div class="facture-header">
        <div>
          <div class="facture-brand">🛞 GVP — Gestion Pneu</div>
          <div class="facture-sub">Système de Gestion de Vente</div>
        </div>
        <div style="text-align:right">
          <div class="facture-ref">${v.ref_facture}</div>
          <div class="facture-sub">${fmt.date(v.date_vente)}</div>
          <div style="margin-top:6px"><span class="badge ${bCls}">${v.statut}</span></div>
        </div>
      </div>
      <div style="padding:14px 20px;border-bottom:1px solid var(--border);background:var(--steel)">
        <div style="font-size:10px;letter-spacing:.10em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px">Facturé à</div>
        <div style="font-weight:700;font-size:15px">${v.client_nom}</div>
        <div style="font-size:12px;color:var(--text-muted)">${v.client_tel} · ${v.client_adresse}</div>
      </div>
      <table style="width:100%;border-collapse:collapse;font-size:12.5px">
        <thead>
          <tr style="background:var(--steel-mid)">
            <th style="padding:9px 16px;text-align:left;font-size:10px;text-transform:uppercase;letter-spacing:.10em;color:var(--text-muted)">Produit</th>
            <th style="padding:9px 16px;text-align:center;color:var(--text-muted);font-size:10px;text-transform:uppercase">Qté</th>
            <th style="padding:9px 16px;text-align:right;color:var(--text-muted);font-size:10px;text-transform:uppercase">Prix U.</th>
            <th style="padding:9px 16px;text-align:right;color:var(--text-muted);font-size:10px;text-transform:uppercase">Total</th>
          </tr>
        </thead>
        <tbody>
          ${v.lignes.map(l => `
            <tr style="border-top:1px solid var(--border)">
              <td style="padding:11px 16px">
                <div style="font-weight:700">${l.marque} ${l.modele}</div>
                <div style="font-size:11px;color:var(--text-muted)">${l.dimension}</div>
              </td>
              <td style="padding:11px 16px;text-align:center;font-family:var(--font-mono)">${l.quantite}</td>
              <td style="padding:11px 16px;text-align:right;font-family:var(--font-mono)">${fmt.money(l.prix_unitaire)}</td>
              <td style="padding:11px 16px;text-align:right;font-family:var(--font-mono);font-weight:700">${fmt.money(l.quantite * l.prix_unitaire)}</td>
            </tr>`).join('')}
        </tbody>
      </table>
      <div style="padding:14px 20px;background:var(--steel);display:flex;flex-direction:column;align-items:flex-end;gap:5px">
        <div style="display:flex;justify-content:space-between;width:220px;font-size:13px">
          <span style="color:var(--text-muted)">Sous-total</span>
          <span class="mono">${fmt.money(sub)}</span>
        </div>
        ${+v.remise > 0 ? `<div style="display:flex;justify-content:space-between;width:220px;font-size:13px;color:var(--danger)">
          <span>Remise (${v.remise}%)</span>
          <span class="mono">− ${fmt.money(sub * v.remise / 100)}</span>
        </div>` : ''}
        <div style="display:flex;justify-content:space-between;width:220px;font-family:var(--font-display);font-size:20px;letter-spacing:.06em;color:var(--gold-bright);border-top:1px solid var(--border);padding-top:8px;margin-top:2px">
          <span>TOTAL</span><span class="mono">${fmt.money(total)}</span>
        </div>
        <div style="font-size:11px;color:var(--text-muted);margin-top:2px">Mode de paiement : ${v.paiement}</div>
      </div>
    </div>`;
  document.getElementById('modal-facture').classList.add('open');
}

async function marquerPayee(id) {
  const r = await apiFetch('update_statut', { id, statut: 'Payée' }, 'POST');
  if (r.success) { toast('Vente marquée comme payée ✅'); loadVentes(); }
  else toast(r.message, 'danger');
}

async function deleteVente(id, ref) {
  if (!confirm(`Supprimer la vente "${ref}" ?`)) return;
  const r = await apiFetch('delete_vente', { id }, 'POST');
  if (r.success) { toast(r.message); loadVentes(); updateStockBadge(); }
  else toast(r.message, 'danger');
}

/* ============================================================
   STOCK
   ============================================================ */
async function loadStock() {
  const [rp, rm] = await Promise.all([apiFetch('list_produits'), apiFetch('stock_par_marque')]);

  // Tableau stock
  const tbody = document.getElementById('stock-tbody');
  if (rp.success && rp.data.length) {
    tbody.innerHTML = rp.data.map(p => {
      const pct    = Math.min(100, Math.round(p.stock / Math.max(1, p.stock_min * 3) * 100));
      const clsPrg = p.stock == 0 ? 'red' : +p.stock <= +p.stock_min ? 'amber' : 'green';
      const status = p.stock == 0 ? '🔴 Rupture' : +p.stock <= +p.stock_min ? '🟡 Faible' : '🟢 OK';
      return `<tr>
        <td class="mono" style="font-size:12px;font-weight:600">${p.ref}</td>
        <td><span style="font-weight:700">${p.marque}</span> ${p.modele}</td>
        <td class="mono" style="font-size:12px">${p.dimension}</td>
        <td><span class="badge badge-info">${p.type_pneu}</span></td>
        <td>
          <div class="stock-level">
            <div class="stock-row">
              <span class="stock-status">${status}</span>
              <span class="stock-count">${p.stock} u.</span>
            </div>
            <div class="progress-wrap"><div class="progress-bar ${clsPrg}" style="width:${pct}%"></div></div>
            <span class="stock-min">Minimum : ${p.stock_min} u.</span>
          </div>
        </td>
        <td style="color:var(--text-muted);font-size:12px">${p.fournisseur || '—'}</td>
        <td><button class="btn btn-gold btn-xs" onclick="reappro(${p.id}, '${p.marque} ${p.modele}')">📦 Réappro.</button></td>
      </tr>`;
    }).join('');
  } else {
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px">Aucun produit</td></tr>`;
  }

  // Graphique stock par marque
  if (rm.success && rm.data.length) {
    destroyChart('chartStock');
    const ctx = document.getElementById('chartStock').getContext('2d');
    const colors = ['#f0a500','#3b82f6','#22c55e','#ef4444','#a855f7','#06b6d4'];
    charts['chartStock'] = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: rm.data.map(x => x.marque),
        datasets: [{ label: 'Stock (unités)', data: rm.data.map(x => +x.total),
          backgroundColor: rm.data.map((_, i) => colors[i % colors.length]),
          borderRadius: 6, borderSkipped: false }]
      },
      options: {
        responsive: true, indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { color: 'rgba(78,95,128,0.20)' }, ticks: { color: '#5a6580' } },
          y: { grid: { display: false }, ticks: { color: '#8b96b0', font: { weight: '600' } } }
        }
      }
    });
  }
}

async function reappro(id, nom) {
  const qte = prompt(`Quantité à ajouter pour :\n${nom}`);
  if (!qte || isNaN(+qte) || +qte < 1) return;
  const r = await apiFetch('reappro', { id, quantite: +qte }, 'POST');
  if (r.success) { toast(r.message); loadStock(); updateStockBadge(); }
  else toast(r.message, 'danger');
}

/* ============================================================
   RAPPORTS
   ============================================================ */
async function loadRapports() {
  const [rc, rp, rm, re, rs] = await Promise.all([
    apiFetch('top_clients'), apiFetch('top_produits'),
    apiFetch('ca_par_marque'), apiFetch('evolution_annuelle'), apiFetch('statuts_ventes')
  ]);

  // Top clients
  const rankClasses = ['r1','r2','r3'];
  if (rc.success) {
    document.getElementById('top-clients-tbody').innerHTML = rc.data.map((c, i) => `<tr>
      <td><span class="rank-num ${rankClasses[i]||''}">${i+1}</span></td>
      <td style="font-weight:700">${c.nom}</td>
      <td><span class="badge ${c.type_client==='Professionnel'?'badge-info':'badge-muted'}">${c.type_client}</span></td>
      <td class="mono" style="text-align:center">${c.nb_commandes}</td>
      <td class="mono" style="font-weight:700;">${fmt.money(c.ca)}</td>
    </tr>`).join('');
  }

  // Top produits
  if (rp.success) {
    document.getElementById('top-produits-tbody').innerHTML = rp.data.map((p, i) => `<tr>
      <td><span class="rank-num ${rankClasses[i]||''}">${i+1}</span></td>
      <td class="mono" style="font-size:11px;color:var(--text-muted)">${p.ref}</td>
      <td style="font-weight:700">${p.marque} <span style="font-weight:400">${p.modele}</span></td>
      <td class="mono" style="font-weight:700">${p.nb_vendus}</td>
      <td class="mono" style="font-weight:700;">${fmt.money(p.ca)}</td>
    </tr>`).join('');
  }

  renderChartMarques(rm);
  renderChartEvolution(re);
  renderChartStatuts(rs);
}

function renderChartMarques(r) {
  if (!r.success || !r.data.length) return;
  destroyChart('chartMarques');
  const colors = ['#f0a500','#3b82f6','#22c55e','#ef4444','#a855f7','#06b6d4'];
  const ctx = document.getElementById('chartMarques').getContext('2d');
  charts['chartMarques'] = new Chart(ctx, {
    type: 'pie',
    data: {
      labels: r.data.map(x => x.marque),
      datasets: [{ data: r.data.map(x => +x.ca),
        backgroundColor: colors, borderWidth: 3, borderColor: '#141720' }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'right', labels: { color: '#8b96b0', padding: 12, font: { family: 'Outfit', size: 12 } } },
        tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${fmt.money(ctx.raw)}` } }
      }
    }
  });
}

function renderChartEvolution(r) {
  if (!r.success) return;
  destroyChart('chartEvolution');
  const d    = r.data;
  const mois = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
  const el   = document.getElementById('evo-label');
  if (el) el.textContent = `${d.an_prec} vs ${d.an_cour}`;
  const ctx = document.getElementById('chartEvolution').getContext('2d');
  charts['chartEvolution'] = new Chart(ctx, {
    type: 'line',
    data: {
      labels: mois,
      datasets: [
        { label: String(d.an_prec), data: d.annee_precedente,
          borderColor: 'rgba(90,101,128,0.70)', backgroundColor: 'rgba(90,101,128,0.06)',
          tension: 0.4, fill: true, pointRadius: 3, borderWidth: 1.5, pointBackgroundColor: 'rgba(90,101,128,0.7)' },
        { label: String(d.an_cour), data: d.annee_courante,
          borderColor: '#f0a500', backgroundColor: 'rgba(240,165,0,0.08)',
          tension: 0.4, fill: true, pointRadius: 4, borderWidth: 2.5, pointBackgroundColor: '#f0a500' }
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { labels: { color: '#8b96b0', font: { family: 'Outfit', size: 12 } } } },
      scales: {
        y: { grid: { color: 'rgba(78,95,128,0.20)' }, ticks: { color: '#5a6580', callback: v => (v/1000).toFixed(0)+'k' } },
        x: { grid: { display: false }, ticks: { color: '#5a6580' } }
      }
    }
  });
}

function renderChartStatuts(r) {
  if (!r.success) return;
  destroyChart('chartStatuts');
  const colorMap = { 'Payée': '#22c55e', 'En attente': '#f59e0b', 'Impayée': '#ef4444' };
  const ctx = document.getElementById('chartStatuts').getContext('2d');
  charts['chartStatuts'] = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: r.data.map(x => x.statut),
      datasets: [{ data: r.data.map(x => +x.nb),
        backgroundColor: r.data.map(x => colorMap[x.statut] || '#3b82f6'),
        borderWidth: 3, borderColor: '#141720' }]
    },
    options: {
      responsive: true, cutout: '60%',
      plugins: { legend: { position: 'bottom', labels: { color: '#8b96b0', padding: 14, font: { family: 'Outfit', size: 12 } } } }
    }
  });
}

/* ============================================================
   INIT
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
  navigate('dashboard');

  document.addEventListener('click', e => {
    const nav = e.target.closest('[data-page]');
    if (nav) navigate(nav.dataset.page);
  });

  // Actualisation badge stock toutes les 60s
  setInterval(updateStockBadge, 60000);
});
