<?php
require_once 'auth.php';
requireLogin();
$displayName = htmlspecialchars($_SESSION['nom_complet'] ?? $_SESSION['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$initials = strtoupper(substr($_SESSION['username'] ?? 'AD', 0, 2));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Mila Dashboard | Gestion Employés</title>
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
            width: 32px;
            height: 32px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .user-name {
            font-size: 0.85rem;
            font-weight: 500;
            color: #1e293b;
        }

        .btn-logout {
            font-size: 0.85rem;
            color: #64748b;
            text-decoration: none;
            margin-left: 0.5rem;
        }

        .btn-logout:hover {
            color: #dc2626;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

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

        .title-section h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
        }

        .title-section p {
            color: #475569;
            font-size: 0.9rem;
        }

        .search-wrapper {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            background: white;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 0.95rem;
            padding: 0.5rem;
            width: 220px;
            font-family: inherit;
        }

        .table-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        .employe-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 900px;
        }

        .badge-contrat {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-sans { background: #fee2e2; color: #991b1b; }
        .badge-cdi { background: #d1fae5; color: #065f46; }
        .badge-cdd { background: #dbeafe; color: #1e40af; }
        .badge-stage { background: #fef3c7; color: #92400e; }
        .badge-interim { background: #f3e8ff; color: #6b21a8; }

        .contrat-cell { display: flex; flex-direction: column; gap: 0.4rem; align-items: flex-start; }
        .contrat-actions { display: flex; flex-wrap: wrap; gap: 0.35rem; align-items: center; }
        .btn-upload, .btn-replace {
            background: linear-gradient(95deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            padding: 0.35rem 0.85rem;
            border-radius: 1.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-upload:hover, .btn-replace:hover { opacity: 0.9; }
        .btn-delete-contract {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            padding: 0.35rem 0.85rem;
            border-radius: 1.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-delete-contract:hover { background: #fecaca; }
        .link-pdf {
            color: #2563eb;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
        }
        .link-pdf:hover { text-decoration: underline; }

        .modal select {
            width: 100%;
            padding: 0.9rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 1rem;
            font-family: inherit;
        }
        .modal select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
        }

        #contractFileInput { display: none; }

        .employe-table th {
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

        .employe-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-weight: 500;
        }

        .employe-table tbody tr:hover {
            background: #fef9e3;
        }

        .action-btns {
            display: flex;
            gap: 0.6rem;
        }

        .edit-btn, .delete-btn {
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 0.3rem 0.5rem;
            border-radius: 2rem;
            transition: 0.15s;
        }

        .edit-btn:hover { background: #dbeafe; transform: scale(1.05); }
        .delete-btn:hover { background: #fee2e2; transform: scale(1.05); }

        .empty-row td {
            text-align: center;
            padding: 2.5rem;
            color: #64748b;
            font-style: italic;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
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
            animation: fadeInUp 0.25s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px);}
            to { opacity: 1; transform: translateY(0);}
        }

        .modal h3 {
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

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

        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .btn-save { background: #10b981; color: white; padding: 0.7rem 1.5rem; border-radius: 2rem; border: none; font-weight: 600; cursor: pointer; }
        .btn-cancel { background: #ef4444; color: white; padding: 0.7rem 1.5rem; border-radius: 2rem; border: none; font-weight: 600; cursor: pointer; }
        .btn-save:hover { background: #059669; }
        .btn-cancel:hover { background: #dc2626; }

        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #1e293b;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 3rem;
            font-size: 0.9rem;
            z-index: 1100;
            animation: fadeInOut 2s ease forwards;
        }

        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateX(30px); }
            10% { opacity: 1; transform: translateX(0); }
            90% { opacity: 1; }
            100% { opacity: 0; transform: translateX(30px); visibility: hidden; }
        }

        @media (max-width: 700px) {
            .dashboard-container { padding: 0 1rem; }
            .header-card { flex-direction: column; text-align: center; }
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
            <a href="gestion.php" class="nav-link active">Employés</a>
            <a href="pointage.php" class="nav-link">Pointage</a>
            <a href="statistiques.php" class="nav-link">Statistiques</a>
            <?php if (isAdmin()): ?>
            <a href="utilisateurs.php" class="nav-link">Utilisateurs</a>
            <?php endif; ?>
        </nav>
        <div class="user-profile">
            <div class="avatar"><?= $initials ?></div>
            <span class="user-name"><?= $displayName ?></span>
            <a href="logout.php" class="btn-logout" title="Déconnexion">Déconnexion</a>
        </div>
    </div>
</header>

<div class="dashboard-container">
    <div class="header-card">
        <div class="title-section">
            <h2>👥 Gestion des employés</h2>
            <p>Liste interactive • Modifications en temps réel</p>
        </div>
        <div class="search-wrapper">
            <div class="search-box">
                <span>🔍</span>
                <input type="text" id="searchInput" placeholder="Nom ou prénom..." autocomplete="off">
            </div>
            <button class="btn-primary" id="openAddModalBtn">➕ Ajouter</button>
        </div>
    </div>

    <div class="table-card">
        <table class="employe-table">
            <thead>
                <tr><th>Nom</th><th>Prénom</th><th>Âge</th><th>Statut contrat</th><th>Document</th><th>Actions</th></tr>
            </thead>
            <tbody id="employesTableBody"><tr><td colspan="6" class="empty-row">⏳ Chargement...</td></tr></tbody>
        </table>
    </div>
</div>

<div id="employeeModal" class="modal-overlay">
    <div class="modal">
        <h3 id="modalTitle">➕ Nouvel employé</h3>
        <input type="hidden" id="employeeId">
        <input type="text" id="nom" placeholder="Nom">
        <input type="text" id="prenom" placeholder="Prénom">
        <input type="number" id="age" placeholder="Âge" min="18" max="120">
        <select id="statutContrat">
            <option value="sans_contrat">Sans contrat</option>
            <option value="cdi">CDI</option>
            <option value="cdd">CDD</option>
            <option value="stage">Stage</option>
            <option value="interim">Intérim</option>
        </select>
        <div class="modal-buttons">
            <button class="btn-cancel" id="closeModalBtn">Annuler</button>
            <button class="btn-save" id="saveEmployeeBtn">Enregistrer</button>
        </div>
    </div>
</div>

<input type="file" id="contractFileInput" accept="application/pdf,.pdf">

<script>
    const statutContratLabels = {
        sans_contrat: 'Sans contrat', cdi: 'CDI', cdd: 'CDD', stage: 'Stage', interim: 'Intérim'
    };
    const statutContratBadge = {
        sans_contrat: 'badge-sans', cdi: 'badge-cdi', cdd: 'badge-cdd', stage: 'badge-stage', interim: 'badge-interim'
    };
    let uploadEmployeId = null;

    function showToast(message, type='success') {
        let toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerText = message;
        if(type==='error') toast.style.background = '#dc2626';
        else toast.style.background = '#10b981';
        document.body.appendChild(toast);
        setTimeout(()=>toast.remove(), 2000);
    }

    async function fetchEmployees() {
        try {
            const res = await fetch('get_employees.php');
            const data = await res.json();
            if (data.error === 'unauthorized') {
                window.location.href = 'login.php';
                return;
            }
            renderTable(data);
        } catch(e) {
            document.getElementById('employesTableBody').innerHTML = '<tr><td colspan="6" class="empty-row">❌ Erreur de chargement</td></tr>';
            showToast('Erreur réseau', 'error');
        }
    }

    function renderTable(employees) {
        const tbody = document.getElementById('employesTableBody');
        if(!employees.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="empty-row">📭 Aucun employé</td></tr>';
            return;
        }
        let html = '';
        employees.forEach(emp => {
            const statut = emp.statut_contrat || 'sans_contrat';
            const badgeCls = statutContratBadge[statut] || 'badge-sans';
            const hasPdf = emp.fichier_contrat && emp.fichier_contrat.length > 0;
            const docCell = hasPdf
                ? `<div class="contrat-actions">
                    <a class="link-pdf" href="view_contract.php?id=${emp.id}" target="_blank">📄 Voir</a>
                    <button type="button" class="btn-replace" data-id="${emp.id}">🔄 Remplacer</button>
                    <button type="button" class="btn-delete-contract" data-id="${emp.id}">🗑️ Supprimer</button>
                   </div>`
                : `<button type="button" class="btn-upload" data-id="${emp.id}">📤 Upload PDF</button>`;
            html += `<tr>
                        <td>${escapeHtml(emp.nom)}</td>
                        <td>${escapeHtml(emp.prenom)}</td>
                        <td>${emp.age} ans</td>
                        <td><span class="badge-contrat ${badgeCls}">${statutContratLabels[statut] || statut}</span></td>
                        <td><div class="contrat-cell">${docCell}</div></td>
                        <td class="action-btns">
                            <button class="edit-btn" data-id="${emp.id}" data-nom="${escapeHtml(emp.nom)}" data-prenom="${escapeHtml(emp.prenom)}" data-age="${emp.age}" data-statut="${statut}">✏️</button>
                            <button class="delete-btn" data-id="${emp.id}">🗑️</button>
                        </td>
                    </tr>`;
        });
        tbody.innerHTML = html;
        document.querySelectorAll('.edit-btn').forEach(btn => btn.addEventListener('click', () =>
            openEditModal(btn.dataset.id, btn.dataset.nom, btn.dataset.prenom, btn.dataset.age, btn.dataset.statut)));
        document.querySelectorAll('.delete-btn').forEach(btn => btn.addEventListener('click', () => confirmDelete(btn.dataset.id)));
        document.querySelectorAll('.btn-upload, .btn-replace').forEach(btn =>
            btn.addEventListener('click', () => triggerUpload(btn.dataset.id)));
        document.querySelectorAll('.btn-delete-contract').forEach(btn =>
            btn.addEventListener('click', () => confirmDeleteContract(btn.dataset.id)));
    }

    async function confirmDeleteContract(id) {
        if (!confirm('Supprimer le contrat PDF sans en ajouter un autre ?')) return;
        try {
            const res = await fetch('delete_contract.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const result = await res.json();
            if (result.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if (result.success) {
                fetchEmployees();
                showToast('Contrat supprimé');
            } else {
                showToast(result.message || 'Erreur suppression', 'error');
            }
        } catch (e) {
            showToast('Erreur réseau', 'error');
        }
    }

    function triggerUpload(id) {
        uploadEmployeId = id;
        document.getElementById('contractFileInput').click();
    }

    async function uploadContract(file) {
        if (!uploadEmployeId || !file) return;
        if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
            showToast('Seuls les fichiers PDF sont acceptés', 'error');
            return;
        }
        const formData = new FormData();
        formData.append('employe_id', uploadEmployeId);
        formData.append('contrat', file);
        try {
            const res = await fetch('upload_contract.php', { method: 'POST', body: formData });
            const result = await res.json();
            if (result.success) {
                showToast('Contrat PDF enregistré');
                fetchEmployees();
            } else {
                showToast(result.message || 'Erreur upload', 'error');
            }
        } catch (e) {
            showToast('Erreur réseau', 'error');
        }
        uploadEmployeId = null;
        document.getElementById('contractFileInput').value = '';
    }

    function escapeHtml(str) { return str.replace(/[&<>]/g, m=> m==='&'?'&amp;': m==='<'?'&lt;':'&gt;'); }

    document.getElementById('searchInput').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#employesTableBody tr');
        rows.forEach(row => {
            if(row.cells.length<3) return;
            const nom = row.cells[0]?.innerText.toLowerCase() || '';
            const prenom = row.cells[1]?.innerText.toLowerCase() || '';
            row.style.display = (nom.includes(term) || prenom.includes(term)) ? '' : 'none';
        });
    });

    const modal = document.getElementById('employeeModal');
    const modalTitle = document.getElementById('modalTitle');
    const employeeId = document.getElementById('employeeId');
    const nomInput = document.getElementById('nom');
    const prenomInput = document.getElementById('prenom');
    const ageInput = document.getElementById('age');
    const statutContratInput = document.getElementById('statutContrat');

    function openAddModal() {
        modalTitle.innerText = '➕ Ajouter un employé';
        employeeId.value = '';
        nomInput.value = '';
        prenomInput.value = '';
        ageInput.value = '';
        statutContratInput.value = 'sans_contrat';
        modal.style.display = 'flex';
    }

    function openEditModal(id, nom, prenom, age, statut) {
        modalTitle.innerText = '✏️ Modifier l’employé';
        employeeId.value = id;
        nomInput.value = nom;
        prenomInput.value = prenom;
        ageInput.value = age;
        statutContratInput.value = statut || 'sans_contrat';
        modal.style.display = 'flex';
    }

    function closeModal() { modal.style.display = 'none'; }

    async function saveEmployee() {
        const id = employeeId.value;
        const nom = nomInput.value.trim();
        const prenom = prenomInput.value.trim();
        const age = parseInt(ageInput.value.trim(),10);
        if(!nom || !prenom || isNaN(age) || age<18 || age>120) {
            showToast('Âge entre 18 et 120 requis', 'error');
            return;
        }
        const statut_contrat = statutContratInput.value;
        const url = id ? 'update_employee.php' : 'add_employee.php';
        const payload = id ? {id, nom, prenom, age, statut_contrat} : {nom, prenom, age, statut_contrat};
        try {
            const res = await fetch(url, {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload)});
            const result = await res.json();
            if(result.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if(result.success) {
                closeModal();
                fetchEmployees();
                showToast(id ? 'Employé modifié' : 'Employé ajouté');
            } else showToast('Erreur : '+result.message, 'error');
        } catch(e) { showToast('Erreur réseau', 'error'); }
    }

    async function confirmDelete(id) {
        if(!confirm('Supprimer définitivement ?')) return;
        try {
            const res = await fetch('delete_employee.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id})});
            const result = await res.json();
            if(result.error === 'unauthorized') { window.location.href = 'login.php'; return; }
            if(result.success) { fetchEmployees(); showToast('Employé supprimé'); }
            else showToast('Erreur suppression', 'error');
        } catch(e) { showToast('Erreur réseau', 'error'); }
    }

    document.getElementById('openAddModalBtn').addEventListener('click', openAddModal);
    document.getElementById('saveEmployeeBtn').addEventListener('click', saveEmployee);
    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('contractFileInput').addEventListener('change', e => {
        if (e.target.files.length) uploadContract(e.target.files[0]);
    });
    window.addEventListener('click', e => { if(e.target === modal) closeModal(); });
    fetchEmployees();
</script>
</body>
</html>
