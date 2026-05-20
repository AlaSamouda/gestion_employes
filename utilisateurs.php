<?php
require_once 'auth.php';
requireAdmin();
$displayName = htmlspecialchars($_SESSION['nom_complet'] ?? $_SESSION['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$initials = strtoupper(substr($_SESSION['username'] ?? 'AD', 0, 2));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mila | Gestion des utilisateurs</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/mila-common.css">
    <style>
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            padding: 0.4rem 1rem 0.4rem 0.8rem;
            border-radius: 40px;
            border: 1px solid #e2e8f0;
        }
        .avatar {
            width: 32px; height: 32px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: bold; font-size: 0.9rem;
        }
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
        .table-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 500px;
        }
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
        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-weight: 500;
        }
        .data-table tbody tr:hover { background: #fef9e3; }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-admin { background: #e0e7ff; color: #1e40af; }
        .badge-user { background: #f1f5f9; color: #475569; }
        .empty-row td {
            text-align: center;
            padding: 2.5rem;
            color: #64748b;
            font-style: italic;
        }
        .delete-btn {
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 0.3rem 0.5rem;
            border-radius: 2rem;
            transition: 0.15s;
        }
        .delete-btn:hover { background: #fee2e2; transform: scale(1.05); }
        .no-action { color: #94a3b8; font-size: 0.85rem; }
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
        .modal {
            background: white;
            border-radius: 2rem;
            width: 90%;
            max-width: 500px;
            padding: 2rem;
        }
        .modal h3 { font-size: 1.6rem; font-weight: 600; margin-bottom: 1.5rem; }
        .modal input {
            width: 100%;
            padding: 0.9rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 1rem;
            font-family: inherit;
        }
        .modal input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
        }
        .modal-buttons { display: flex; justify-content: flex-end; gap: 1rem; }
        .btn-save { background: #10b981; color: white; padding: 0.7rem 1.5rem; border-radius: 2rem; border: none; font-weight: 600; cursor: pointer; }
        .btn-cancel { background: #ef4444; color: white; padding: 0.7rem 1.5rem; border-radius: 2rem; border: none; font-weight: 600; cursor: pointer; }
        .toast {
            position: fixed;
            bottom: 20px; right: 20px;
            background: #1e293b;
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
            <a href="pointage.php" class="nav-link">Pointage</a>
            <a href="statistiques.php" class="nav-link">Statistiques</a>
            <a href="utilisateurs.php" class="nav-link active">Utilisateurs</a>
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
            <h2>🔐 Gestion des utilisateurs</h2>
            <p>Créez des comptes pour permettre la connexion à l'application</p>
        </div>
        <button class="btn-primary" id="openAddUserModalBtn">➕ Ajouter un utilisateur</button>
    </div>

    <div class="table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Identifiant</th>
                    <th>Nom complet</th>
                    <th>Rôle</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <tr><td colspan="5" class="empty-row">⏳ Chargement...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div id="userModal" class="modal-overlay">
    <div class="modal">
        <h3>➕ Nouvel utilisateur</h3>
        <input type="text" id="newUsername" placeholder="Identifiant (ex: jean.dupont)">
        <input type="text" id="newNomComplet" placeholder="Nom complet">
        <input type="password" id="newPassword" placeholder="Mot de passe (6 caractères min.)">
        <div class="modal-buttons">
            <button class="btn-cancel" id="closeUserModalBtn">Annuler</button>
            <button class="btn-save" id="saveUserBtn">Créer le compte</button>
        </div>
    </div>
</div>

<script>
    function showToast(message, isError = false) {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.style.background = isError ? '#dc2626' : '#10b981';
        toast.innerText = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>]/g, m => m === '&' ? '&amp;' : m === '<' ? '&lt;' : '&gt;');
    }

    function formatDate(dateStr) {
        if (!dateStr) return '—';
        const d = new Date(dateStr);
        return d.toLocaleDateString('fr-FR');
    }

    async function fetchUsers() {
        try {
            const res = await fetch('get_users.php');
            const data = await res.json();
            if (data.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if (data.error === 'forbidden') { window.location.href = 'gestion.php'; return; }
            renderTable(data);
        } catch (e) {
            document.getElementById('usersTableBody').innerHTML =
                '<tr><td colspan="5" class="empty-row">❌ Erreur de chargement</td></tr>';
        }
    }

    function renderTable(users) {
        const tbody = document.getElementById('usersTableBody');
        if (!users.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="empty-row">📭 Aucun utilisateur</td></tr>';
            return;
        }
        let html = '';
        users.forEach(u => {
            const badge = u.role === 'admin'
                ? '<span class="badge badge-admin">Admin</span>'
                : '<span class="badge badge-user">Utilisateur</span>';
            const actions = u.role === 'admin'
                ? '<span class="no-action">—</span>'
                : `<button class="delete-btn" data-id="${u.id}" data-username="${escapeHtml(u.username)}" title="Supprimer">🗑️</button>`;
            html += `<tr>
                <td>${escapeHtml(u.username)}</td>
                <td>${escapeHtml(u.nom_complet || '—')}</td>
                <td>${badge}</td>
                <td>${formatDate(u.created_at)}</td>
                <td>${actions}</td>
            </tr>`;
        });
        tbody.innerHTML = html;
        document.querySelectorAll('.delete-btn').forEach(btn =>
            btn.addEventListener('click', () => confirmDelete(btn.dataset.id, btn.dataset.username))
        );
    }

    async function confirmDelete(id, username) {
        if (!confirm(`Supprimer l'utilisateur « ${username} » ?`)) return;
        try {
            const res = await fetch('delete_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const result = await res.json();
            if (result.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if (result.error === 'forbidden') { window.location.href = 'gestion.php'; return; }
            if (result.success) {
                fetchUsers();
                showToast('Utilisateur supprimé');
            } else {
                showToast(result.message || 'Erreur lors de la suppression', true);
            }
        } catch (e) {
            showToast('Erreur réseau', true);
        }
    }

    const modal = document.getElementById('userModal');

    function openAddModal() {
        document.getElementById('newUsername').value = '';
        document.getElementById('newNomComplet').value = '';
        document.getElementById('newPassword').value = '';
        modal.style.display = 'flex';
    }

    function closeModal() { modal.style.display = 'none'; }

    async function saveUser() {
        const username = document.getElementById('newUsername').value.trim();
        const nom_complet = document.getElementById('newNomComplet').value.trim();
        const password = document.getElementById('newPassword').value;

        if (!username || !nom_complet || !password) {
            showToast('Tous les champs sont obligatoires', true);
            return;
        }
        if (username.length < 3 || password.length < 6) {
            showToast('Identifiant (3 min.) ou mot de passe (6 min.) trop court', true);
            return;
        }

        try {
            const res = await fetch('add_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, nom_complet, password })
            });
            const result = await res.json();
            if (result.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if (result.error === 'forbidden') { window.location.href = 'gestion.php'; return; }
            if (result.success) {
                closeModal();
                fetchUsers();
                showToast('Utilisateur créé avec succès');
            } else {
                showToast(result.message || 'Erreur lors de la création', true);
            }
        } catch (e) {
            showToast('Erreur réseau', true);
        }
    }

    document.getElementById('openAddUserModalBtn').addEventListener('click', openAddModal);
    document.getElementById('saveUserBtn').addEventListener('click', saveUser);
    document.getElementById('closeUserModalBtn').addEventListener('click', closeModal);
    window.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    fetchUsers();
</script>
</body>
</html>
