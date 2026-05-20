<?php
require_once 'auth.php';
requireLogin();
$displayName = htmlspecialchars($_SESSION['nom_complet'] ?? $_SESSION['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$initials = strtoupper(substr($_SESSION['username'] ?? 'AD', 0, 2));
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mila | Pointage / Présence</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/mila-common.css">
    <style>
        .user-profile { display: flex; align-items: center; gap: 12px; background: #f8fafc; padding: 0.4rem 1rem 0.4rem 0.8rem; border-radius: 40px; border: 1px solid #e2e8f0; }
        .avatar { width: 32px; height: 32px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.9rem; }
        .user-name { font-size: 0.85rem; font-weight: 500; color: #1e293b; }
        .btn-logout { font-size: 0.85rem; color: #64748b; text-decoration: none; margin-left: 0.5rem; }
        .btn-logout:hover { color: #dc2626; }
        .dashboard-container { max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem; }
        .header-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            border: 1px solid rgba(255,255,255,0.6);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .title-section h2 { font-size: 1.5rem; font-weight: 700; color: #0f172a; }
        .title-section p { color: #475569; font-size: 0.9rem; }
        .search-wrapper { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; }
        .filter-box {
            background: white;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .filter-box input, .filter-box select { border: none; outline: none; font-size: 0.95rem; font-family: inherit; }
        .table-card { background: white; border-radius: 1.5rem; box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1); overflow-x: auto; }
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 700px; }
        .data-table th {
            background: #f1f5f9;
            padding: 1.2rem 1rem;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .data-table td { padding: 1rem; border-bottom: 1px solid #f1f5f9; color: #1e293b; font-weight: 500; }
        .data-table tbody tr:hover { background: #fef9e3; }
        .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 600; }
        .badge-present { background: #d1fae5; color: #065f46; }
        .badge-absent { background: #fee2e2; color: #991b1b; }
        .badge-retard { background: #fef3c7; color: #92400e; }
        .action-btns { display: flex; gap: 0.6rem; }
        .edit-btn, .delete-btn { background: none; border: none; font-size: 1.3rem; cursor: pointer; padding: 0.3rem 0.5rem; border-radius: 2rem; transition: 0.15s; }
        .edit-btn:hover { background: #dbeafe; transform: scale(1.05); }
        .delete-btn:hover { background: #fee2e2; transform: scale(1.05); }
        .empty-row td { text-align: center; padding: 2.5rem; color: #64748b; font-style: italic; }
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal { background: white; border-radius: 2rem; width: 90%; max-width: 500px; padding: 2rem; max-height: 90vh; overflow-y: auto; }
        .modal h3 { font-size: 1.6rem; font-weight: 600; margin-bottom: 1.5rem; }
        .modal label { display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem; }
        .modal .field { margin-bottom: 1rem; }
        .modal input, .modal select, .modal textarea {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 1rem;
            font-family: inherit;
        }
        .modal textarea { resize: vertical; min-height: 70px; }
        .modal input:focus, .modal select:focus, .modal textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
        }
        .modal-buttons { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 0.5rem; }
        .btn-save { background: #10b981; color: white; padding: 0.7rem 1.5rem; border-radius: 2rem; border: none; font-weight: 600; cursor: pointer; }
        .btn-cancel { background: #ef4444; color: white; padding: 0.7rem 1.5rem; border-radius: 2rem; border: none; font-weight: 600; cursor: pointer; }
        .toast {
            position: fixed;
            bottom: 20px; right: 20px;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 3rem;
            font-size: 0.9rem;
            z-index: 1100;
        }
    </style>
</head>
<body>

<header class="dashboard-header">
    <div class="header-container">
        <a href="index.php" class="logo-area">
            <div class="logo-icon">M</div>
            <div>
                <span class="company-name">Mila</span>
                <span class="company-badge">RH</span>
            </div>
        </a>
        <nav class="nav-menu">
            <a href="gestion.php" class="nav-link">Employés</a>
            <a href="pointage.php" class="nav-link active">Pointage</a>
            <a href="statistiques.php" class="nav-link">Statistiques</a>
            <?php if (isAdmin()): ?>
            <a href="utilisateurs.php" class="nav-link">Utilisateurs</a>
            <?php endif; ?>
        </nav>
        <div class="user-profile">
            <div class="avatar"><?= $initials ?></div>
            <span class="user-name"><?= $displayName ?></span>
            <a href="logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </div>
</header>

<div class="dashboard-container">
    <div class="header-card">
        <div class="title-section">
            <h2>🕐 Pointage / Présence</h2>
            <p>Suivi des présences par employé et par jour</p>
        </div>
        <div class="search-wrapper">
            <div class="filter-box">
                <span>📅</span>
                <input type="date" id="filterDate" value="<?= $today ?>">
            </div>
            <button type="button" class="btn-outline" id="clearFilterBtn">Tout afficher</button>
            <button class="btn-primary" id="openAddModalBtn">➕ Enregistrer</button>
        </div>
    </div>

    <div class="table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employé</th>
                    <th>Arrivée</th>
                    <th>Départ</th>
                    <th>Statut</th>
                    <th>Remarque</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="pointagesTableBody">
                <tr><td colspan="7" class="empty-row">⏳ Chargement...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div id="pointageModal" class="modal-overlay">
    <div class="modal">
        <h3 id="modalTitle">➕ Nouveau pointage</h3>
        <input type="hidden" id="pointageId">
        <div class="field">
            <label for="employeId">Employé</label>
            <select id="employeId" required></select>
        </div>
        <div class="field">
            <label for="dateJour">Date</label>
            <input type="date" id="dateJour" required>
        </div>
        <div class="field">
            <label for="heureArrivee">Heure d'arrivée</label>
            <input type="time" id="heureArrivee">
        </div>
        <div class="field">
            <label for="heureDepart">Heure de départ</label>
            <input type="time" id="heureDepart">
        </div>
        <div class="field">
            <label for="statut">Statut</label>
            <select id="statut" required>
                <option value="present">Présent</option>
                <option value="retard">Retard</option>
                <option value="absent">Absent</option>
            </select>
        </div>
        <div class="field">
            <label for="remarque">Remarque</label>
            <textarea id="remarque" placeholder="Optionnel"></textarea>
        </div>
        <div class="modal-buttons">
            <button class="btn-cancel" id="closeModalBtn">Annuler</button>
            <button class="btn-save" id="savePointageBtn">Enregistrer</button>
        </div>
    </div>
</div>

<script>
    let employeesList = [];
    let filterByDate = true;

    const statutLabels = { present: 'Présent', absent: 'Absent', retard: 'Retard' };

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.style.background = type === 'error' ? '#dc2626' : '#10b981';
        toast.innerText = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>]/g, m => m === '&' ? '&amp;' : m === '<' ? '&lt;' : '&gt;');
    }

    function formatDateFr(dateStr) {
        if (!dateStr) return '—';
        const [y, m, d] = dateStr.split('-');
        return `${d}/${m}/${y}`;
    }

    function formatTime(t) {
        if (!t) return '—';
        return t.substring(0, 5);
    }

    function statutBadge(statut) {
        const cls = statut === 'present' ? 'badge-present' : statut === 'absent' ? 'badge-absent' : 'badge-retard';
        return `<span class="badge ${cls}">${statutLabels[statut] || statut}</span>`;
    }

    async function loadEmployees() {
        const res = await fetch('get_employees.php');
        const data = await res.json();
        if (data.error === 'unauthorized') { window.location.href = 'login.php'; return; }
        employeesList = data;
        const select = document.getElementById('employeId');
        select.innerHTML = '<option value="">— Choisir un employé —</option>';
        employeesList.forEach(emp => {
            select.innerHTML += `<option value="${emp.id}">${escapeHtml(emp.nom)} ${escapeHtml(emp.prenom)}</option>`;
        });
    }

    async function fetchPointages() {
        try {
            let url = 'get_pointages.php';
            if (filterByDate) {
                const date = document.getElementById('filterDate').value;
                if (date) url += '?date=' + encodeURIComponent(date);
            }
            const res = await fetch(url);
            const data = await res.json();
            if (data.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            renderTable(data);
        } catch (e) {
            document.getElementById('pointagesTableBody').innerHTML =
                '<tr><td colspan="7" class="empty-row">❌ Erreur de chargement</td></tr>';
        }
    }

    function renderTable(rows) {
        const tbody = document.getElementById('pointagesTableBody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-row">📭 Aucun pointage</td></tr>';
            return;
        }
        let html = '';
        rows.forEach(p => {
            html += `<tr>
                <td>${formatDateFr(p.date_jour)}</td>
                <td>${escapeHtml(p.nom)} ${escapeHtml(p.prenom)}</td>
                <td>${formatTime(p.heure_arrivee)}</td>
                <td>${formatTime(p.heure_depart)}</td>
                <td>${statutBadge(p.statut)}</td>
                <td>${escapeHtml(p.remarque || '—')}</td>
                <td class="action-btns">
                    <button class="edit-btn" data-id="${p.id}">✏️</button>
                    <button class="delete-btn" data-id="${p.id}">🗑️</button>
                </td>
            </tr>`;
        });
        tbody.innerHTML = html;
        rows.forEach((p, i) => {
            const editBtn = tbody.querySelectorAll('.edit-btn')[i];
            editBtn.addEventListener('click', () => openEditModal(p));
        });
        tbody.querySelectorAll('.delete-btn').forEach(btn =>
            btn.addEventListener('click', () => confirmDelete(btn.dataset.id))
        );
    }

    const modal = document.getElementById('pointageModal');

    function openAddModal() {
        document.getElementById('modalTitle').innerText = '➕ Nouveau pointage';
        document.getElementById('pointageId').value = '';
        document.getElementById('employeId').value = '';
        document.getElementById('dateJour').value = document.getElementById('filterDate').value || '<?= $today ?>';
        document.getElementById('heureArrivee').value = '';
        document.getElementById('heureDepart').value = '';
        document.getElementById('statut').value = 'present';
        document.getElementById('remarque').value = '';
        modal.style.display = 'flex';
    }

    function openEditModal(p) {
        document.getElementById('modalTitle').innerText = '✏️ Modifier le pointage';
        document.getElementById('pointageId').value = p.id;
        document.getElementById('employeId').value = p.employe_id;
        document.getElementById('dateJour').value = p.date_jour;
        document.getElementById('heureArrivee').value = p.heure_arrivee ? p.heure_arrivee.substring(0, 5) : '';
        document.getElementById('heureDepart').value = p.heure_depart ? p.heure_depart.substring(0, 5) : '';
        document.getElementById('statut').value = p.statut;
        document.getElementById('remarque').value = p.remarque || '';
        modal.style.display = 'flex';
    }

    function closeModal() { modal.style.display = 'none'; }

    function getPayload() {
        return {
            employe_id: parseInt(document.getElementById('employeId').value, 10),
            date_jour: document.getElementById('dateJour').value,
            heure_arrivee: document.getElementById('heureArrivee').value || null,
            heure_depart: document.getElementById('heureDepart').value || null,
            statut: document.getElementById('statut').value,
            remarque: document.getElementById('remarque').value.trim() || null
        };
    }

    async function savePointage() {
        const id = document.getElementById('pointageId').value;
        const payload = getPayload();
        if (!payload.employe_id || !payload.date_jour || !payload.statut) {
            showToast('Employé, date et statut obligatoires', 'error');
            return;
        }
        const url = id ? 'update_pointage.php' : 'add_pointage.php';
        if (id) payload.id = parseInt(id, 10);

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await res.json();
            if (result.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if (result.success) {
                closeModal();
                fetchPointages();
                showToast(id ? 'Pointage modifié' : 'Pointage enregistré');
            } else {
                showToast(result.message || 'Erreur', 'error');
            }
        } catch (e) {
            showToast('Erreur réseau', 'error');
        }
    }

    async function confirmDelete(id) {
        if (!confirm('Supprimer ce pointage ?')) return;
        try {
            const res = await fetch('delete_pointage.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const result = await res.json();
            if (result.success) {
                fetchPointages();
                showToast('Pointage supprimé');
            } else {
                showToast(result.message || 'Erreur suppression', 'error');
            }
        } catch (e) {
            showToast('Erreur réseau', 'error');
        }
    }

    document.getElementById('openAddModalBtn').addEventListener('click', openAddModal);
    document.getElementById('savePointageBtn').addEventListener('click', savePointage);
    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('filterDate').addEventListener('change', () => { filterByDate = true; fetchPointages(); });
    document.getElementById('clearFilterBtn').addEventListener('click', () => { filterByDate = false; fetchPointages(); });
    window.addEventListener('click', e => { if (e.target === modal) closeModal(); });

    loadEmployees().then(fetchPointages);
</script>
</body>
</html>
