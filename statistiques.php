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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mila | Statistiques</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/mila-common.css">
    <style>
        .user-profile { display: flex; align-items: center; gap: 12px; background: #f8fafc; padding: 0.4rem 1rem 0.4rem 0.8rem; border-radius: 40px; border: 1px solid #e2e8f0; }
        .avatar { width: 32px; height: 32px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.9rem; }
        .user-name { font-size: 0.85rem; font-weight: 500; color: #1e293b; }
        .btn-logout { font-size: 0.85rem; color: #64748b; text-decoration: none; margin-left: 0.5rem; }
        .btn-logout:hover { color: #dc2626; }
        .dashboard-container { max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem 3rem; }
        .page-title { margin-bottom: 2rem; }
        .page-title h2 { font-size: 1.8rem; font-weight: 800; color: #0f172a; }
        .page-title p { color: #64748b; margin-top: 0.35rem; }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.2rem;
            margin-bottom: 2rem;
        }
        .kpi-card {
            background: white;
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 12px 24px -8px rgba(0,0,0,0.08);
            border: 1px solid #f1f5f9;
        }
        .kpi-card .label { font-size: 0.85rem; color: #64748b; font-weight: 500; }
        .kpi-card .value { font-size: 2rem; font-weight: 800; color: #0f172a; margin: 0.3rem 0; }
        .kpi-card .sub { font-size: 0.8rem; color: #94a3b8; }
        .kpi-card.blue .value { color: #2563eb; }
        .kpi-card.green .value { color: #059669; }
        .kpi-card.red .value { color: #dc2626; }
        .kpi-card.amber .value { color: #d97706; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 1.5rem;
        }
        .stat-card {
            background: white;
            border-radius: 1.5rem;
            padding: 1.8rem;
            box-shadow: 0 12px 24px -8px rgba(0,0,0,0.08);
            border: 1px solid #f1f5f9;
        }
        .stat-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.3rem;
        }
        .stat-card .desc {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        .bar-row { margin-bottom: 1rem; }
        .bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.35rem;
        }
        .bar-track {
            height: 12px;
            background: #f1f5f9;
            border-radius: 1rem;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            border-radius: 1rem;
            transition: width 0.6s ease;
        }
        .fill-green { background: linear-gradient(90deg, #10b981, #059669); }
        .fill-red { background: linear-gradient(90deg, #f87171, #dc2626); }
        .fill-amber { background: linear-gradient(90deg, #fbbf24, #d97706); }
        .fill-blue { background: linear-gradient(90deg, #60a5fa, #2563eb); }
        .fill-slate { background: linear-gradient(90deg, #94a3b8, #64748b); }
        .fill-purple { background: linear-gradient(90deg, #c084fc, #7c3aed); }

        .donut-wrap {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .donut {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            position: relative;
            flex-shrink: 0;
        }
        .donut-center {
            position: absolute;
            inset: 22px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            font-weight: 800;
            color: #0f172a;
            font-size: 1.4rem;
        }
        .donut-center span { font-size: 0.7rem; font-weight: 500; color: #64748b; }
        .legend { display: flex; flex-direction: column; gap: 0.6rem; }
        .legend-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #334155; }
        .legend-dot { width: 12px; height: 12px; border-radius: 50%; }

        .loading { text-align: center; padding: 3rem; color: #64748b; }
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
            <a href="statistiques.php" class="nav-link active">Statistiques</a>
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
    <div class="page-title">
        <h2>📊 Statistiques</h2>
        <p>Vue d'ensemble des pointages et des contrats employés</p>
    </div>

    <div id="statsContent" class="loading">⏳ Chargement des statistiques...</div>
</div>

<script>
    const statutContratLabels = {
        sans_contrat: 'Sans contrat',
        cdi: 'CDI',
        cdd: 'CDD',
        stage: 'Stage',
        interim: 'Intérim'
    };

    function barRow(label, count, percent, fillClass) {
        return `
            <div class="bar-row">
                <div class="bar-label"><span>${label}</span><span>${count} (${percent}%)</span></div>
                <div class="bar-track"><div class="bar-fill ${fillClass}" style="width:${percent}%"></div></div>
            </div>`;
    }

    function renderDonut(percentAvec, percentSans) {
        const gradient = `conic-gradient(#2563eb 0% ${percentAvec}%, #e2e8f0 ${percentAvec}% 100%)`;
        return `
            <div class="donut-wrap">
                <div class="donut" style="background:${gradient}">
                    <div class="donut-center">${percentAvec}%<span>avec contrat</span></div>
                </div>
                <div class="legend">
                    <div class="legend-item"><span class="legend-dot" style="background:#2563eb"></span> Avec contrat : ${percentAvec}%</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#e2e8f0;border:1px solid #cbd5e1"></span> Sans contrat : ${percentSans}%</div>
                </div>
            </div>`;
    }

    function renderPointageSection(title, desc, data) {
        if (data.total === 0) {
            return `<div class="stat-card"><h3>${title}</h3><p class="desc">${desc}</p><p style="color:#64748b">Aucun pointage enregistré.</p></div>`;
        }
        return `
            <div class="stat-card">
                <h3>${title}</h3>
                <p class="desc">${desc} — ${data.total} enregistrement(s)</p>
                ${barRow('Présent', data.present, data.pourcent_present, 'fill-green')}
                ${barRow('Retard', data.retard, data.pourcent_retard, 'fill-amber')}
                ${barRow('Absent', data.absent, data.pourcent_absent, 'fill-red')}
            </div>`;
    }

    function renderStats(s) {
        const e = s.employes;
        const statutBars = Object.entries(e.par_statut || {}).map(([key, nb]) => {
            const pct = e.total > 0 ? Math.round((nb / e.total) * 1000) / 10 : 0;
            const colors = { sans_contrat: 'fill-slate', cdi: 'fill-green', cdd: 'fill-blue', stage: 'fill-amber', interim: 'fill-purple' };
            return barRow(statutContratLabels[key] || key, nb, pct, colors[key] || 'fill-blue');
        }).join('');

        document.getElementById('statsContent').className = '';
        document.getElementById('statsContent').innerHTML = `
            <div class="kpi-grid">
                <div class="kpi-card blue">
                    <div class="label">Employés</div>
                    <div class="value">${e.total}</div>
                    <div class="sub">Effectif total</div>
                </div>
                <div class="kpi-card green">
                    <div class="label">Avec contrat</div>
                    <div class="value">${e.pourcent_avec_contrat}%</div>
                    <div class="sub">${e.avec_contrat} / ${e.total} employés</div>
                </div>
                <div class="kpi-card red">
                    <div class="label">Sans contrat</div>
                    <div class="value">${e.pourcent_sans_contrat}%</div>
                    <div class="sub">${e.sans_contrat} / ${e.total} employés</div>
                </div>
                <div class="kpi-card amber">
                    <div class="label">Taux de présence (global)</div>
                    <div class="value">${s.pointages.taux_presence}%</div>
                    <div class="sub">${s.pointages.total} pointages au total</div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>📋 Contrats employés</h3>
                    <p class="desc">Répartition avec / sans contrat (statut RH)</p>
                    ${renderDonut(e.pourcent_avec_contrat, e.pourcent_sans_contrat)}
                </div>

                <div class="stat-card">
                    <h3>📄 Documents PDF</h3>
                    <p class="desc">Employés avec fichier contrat uploadé</p>
                    ${barRow('PDF uploadé', e.avec_pdf, e.pourcent_avec_pdf, 'fill-blue')}
                    ${barRow('Sans PDF', e.sans_pdf, e.pourcent_sans_pdf, 'fill-slate')}
                </div>

                <div class="stat-card">
                    <h3>📑 Détail par type de contrat</h3>
                    <p class="desc">CDI, CDD, stage, intérim…</p>
                    ${statutBars || '<p style="color:#64748b">Aucun employé.</p>'}
                </div>

                ${renderPointageSection('🕐 Pointages — Global', 'Tous les enregistrements', s.pointages)}
                ${renderPointageSection('📅 Pointages — Mois en cours', 'Mois actuel', s.pointages_mois)}
                ${renderPointageSection('📆 Pointages — Semaine en cours', 'Lundi à dimanche', s.pointages_semaine)}
            </div>
        `;
    }

    async function loadStats() {
        try {
            const res = await fetch('get_statistics.php');
            const data = await res.json();
            if (data.error === 'unauthorized') {
                window.location.href = 'login.php';
                return;
            }
            renderStats(data);
        } catch (err) {
            document.getElementById('statsContent').innerHTML =
                '<p class="loading">❌ Erreur de chargement des statistiques</p>';
        }
    }

    loadStats();
</script>
</body>
</html>
