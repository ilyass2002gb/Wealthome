<?php
/**
 * admin_dashboard.php — Admin control panel (StadiumTick-style)
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';
require_admin();


// --- Stats ---
$totalProperties = db()->query('SELECT COUNT(*) FROM `local`')->fetchColumn();
$totalInquiries  = db()->query('SELECT COUNT(*) FROM client')->fetchColumn();
$newInquiries    = db()->query("SELECT COUNT(*) FROM client WHERE status = 'new'")->fetchColumn();

// Total revenue-like stat — sum of Prix
$totalRevenue = db()->query('SELECT COALESCE(SUM(Prix),0) FROM `local`')->fetchColumn();

// Last 5 inquiries
$recentInquiries = db()->query(
    'SELECT c.ID_Client as id, c.Nom as client_name, c.email as client_email, c.subject, c.status, c.created_at, l.title AS prop_title, l.number AS prop_number
     FROM client c
     LEFT JOIN `local` l ON l.ID_Local = c.property_id
     ORDER BY c.created_at DESC
     LIMIT 5'
)->fetchAll();

$adminName = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord — Wealthome Admin</title>
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-bg: #1a2035;
            --sidebar-w: 220px;
            --accent: #2179FF;
            --accent-h: #1E6DE5;
            --body-bg: #f0f2f8;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius: 14px;
            --shadow: 0 2px 16px rgba(0,0,0,.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--body-bg);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 26px 22px 20px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.5px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-logo span { color: #60a5fa; }

        .sidebar-nav {
            flex: 1;
            padding: 18px 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 22px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 0;
            transition: background .18s, color .18s;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .nav-item:hover { background: rgba(255,255,255,.06); color: #fff; }

        .nav-item.active {
            background: rgba(33, 121, 255, 0.1);
            color: #fff;
            border-left: 3px solid #2179FF;
        }

        .nav-item svg { flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px 22px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #f87171;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            padding: 10px 0;
            transition: color .18s;
            background: none;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .btn-logout:hover { color: #fca5a5; }

        /* ===== MAIN ===== */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            padding: 36px 40px;
            min-height: 100vh;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .page-header p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background .18s, transform .15s;
            white-space: nowrap;
        }
        .btn-primary:hover { background: var(--accent-h); transform: translateY(-1px); }

        /* ===== STAT CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 24px 22px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 24px rgba(0,0,0,.1); }

        .stat-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }

        .icon-blue   { background: #eff6ff; }
        .icon-green  { background: #e0f2fe; }
        .icon-yellow { background: #d0ebff; }
        .icon-purple { background: #e0f2fe; }
        .icon-red    { background: #eff6ff; }

        .stat-label { font-size: 12.5px; color: var(--text-muted); font-weight: 500; }
        .stat-value { font-size: 26px; font-weight: 700; color: var(--text-primary); line-height: 1.1; }
        .stat-value.currency { font-size: 20px; }

        /* ===== TABLE SECTION ===== */
        .table-section {
            background: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 28px 28px 10px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h2 { font-size: 17px; font-weight: 700; }

        .badge-pill {
            background: #dbeafe;
            color: #1e40af;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 99px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 10px 14px;
            border-bottom: 1px solid var(--border);
        }

        tbody td {
            padding: 14px 14px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f8faff; }

        .client-name {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }
        .client-name:hover { text-decoration: underline; }

        .status-badge {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 600;
            padding: 3px 11px;
            border-radius: 99px;
        }
        .status-new      { background: #dbeafe; color: #1e40af; }
        .status-read     { background: #eff6ff; color: #3b82f6; }
        .status-confirmed { background: #2179FF; color: #ffffff; }

        .no-data { text-align: center; color: var(--text-muted); padding: 40px 0; font-size: 14px; }

        /* Quick Actions section */
        .quick-section {
            background: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 28px;
            margin-top: 24px;
        }
        .quick-section h2 { font-size: 17px; font-weight: 700; margin-bottom: 18px; }
        .quick-grid { display: flex; gap: 14px; flex-wrap: wrap; }
        .quick-btn {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--body-bg); color: var(--text-primary);
            border: 1.5px solid var(--border); border-radius: 10px;
            padding: 11px 18px; font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none; transition: .18s;
        }
        .quick-btn:hover { background: #e0e7ff; border-color: #818cf8; color: var(--accent); }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 660px) {
            .sidebar { display: none; }
            .main { margin-left: 0; padding: 20px; }
            .stats-grid { grid-template-columns: 1fr; }
        }

        /* ===== CUSTOM LOGOUT MODAL ===== */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(5px);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; opacity: 0; visibility: hidden; transition: .25s;
        }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal-card {
            background: #fff; width: 400px; max-width: 90%; border-radius: 20px; padding: 32px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            transform: translateY(20px); transition: .3s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-align: center;
        }
        .modal-overlay.active .modal-card { transform: translateY(0); }
        .modal-icon {
            width: 56px; height: 56px; border-radius: 50%; background: #fee2e2; color: #ef4444;
            display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;
        }
        .modal-title { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .modal-text { color: #64748b; font-size: 14.5px; line-height: 1.5; margin-bottom: 24px; }
        .modal-footer { display: flex; gap: 12px; justify-content: center; }
        .modal-btn { padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; transition: .2s; }
        .btn-confirm { background: #ef4444; color: #fff; }
        .btn-confirm:hover { background: #dc2626; transform: translateY(-1px); }
        .btn-cancel { background: #f1f5f9; color: #64748b; }
        .btn-cancel:hover { background: #e2e8f0; }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
           <a href="#" class="logo">
                <img src="./assets/images/logo.png" width="190" height="28" alt="Wealthome">
            </a>

    <nav class="sidebar-nav">
        <a href="admin_dashboard.php" class="nav-item active">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="admin_add_property.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Ajouter Propriété
        </a>
        <a href="admin_properties.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Propriétés
        </a>
        <a href="admin_inquiries.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Demandes
            <?php if ($newInquiries > 0): ?>
            <span style="margin-left:auto;background:#f87171;color:#fff;font-size:10px;font-weight:700;padding:1px 7px;border-radius:99px;"><?= $newInquiries ?></span>
            <?php endif; ?>
        </a>
        <a href="index.php" class="nav-item" target="_blank">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            Voir le site
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout" onclick="event.preventDefault(); showLogoutModal();">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Déconnexion
        </a>
    </div>
</aside>

<!-- ===== MAIN ===== -->
<main class="main">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Tableau de Bord</h1>
            <p>Bonjour, <strong><?= $adminName ?></strong>. Voici l'aperçu global.</p>
        </div>
        <a href="admin_add_property.php" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nouvelle Propriété
        </a>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2179FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <div class="stat-label">Propriétés</div>
            <div class="stat-value"><?= $totalProperties ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2179FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="stat-label">Total Demandes</div>
            <div class="stat-value"><?= $totalInquiries ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-yellow">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2179FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </div>
            <div class="stat-label">Revenus Propriétés</div>
            <div class="stat-value currency"><?= number_format((float)$totalRevenue, 2) ?> MAD</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-red">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2179FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="stat-label">Demandes Nouvelles</div>
            <div class="stat-value"><?= $newInquiries ?></div>
        </div>
    </div>

    <!-- Recent Inquiries Table -->
    <div class="table-section" id="inquiries">
        <div class="table-header">
            <h2>Dernières Demandes</h2>
            <span class="badge-pill">Top 5 récents</span>
        </div>

        <?php if (empty($recentInquiries)): ?>
            <p class="no-data">📭 Aucune demande pour l'instant.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Propriété</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentInquiries as $inq): ?>
                <tr>
                    <td>
                        <a href="mailto:<?= htmlspecialchars($inq['client_email']) ?>" class="client-name">
                            <?= htmlspecialchars($inq['client_name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($inq['prop_title'] ?? $inq['subject'] ?? '—') ?></td>
                    <td style="color:var(--text-muted)"><?= htmlspecialchars($inq['client_email']) ?></td>
                    <td style="color:var(--text-muted)"><?= date('d M Y', strtotime($inq['created_at'])) ?></td>
                    <td>
                        <span class="status-badge status-<?= htmlspecialchars($inq['status']) ?>">
                            <?= htmlspecialchars($inq['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="quick-section" id="add-property">
        <h2>Actions Rapides</h2>
        <div class="quick-grid">
            <a href="admin_add_property.php" class="quick-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Ajouter Propriété
            </a>
            <a href="admin_properties.php" class="quick-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                Gérer Propriétés
            </a>
            <a href="admin_inquiries.php" class="quick-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Gérer Demandes
            </a>
            <a href="index.php" class="quick-btn" target="_blank">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Voir le Site
            </a>
            <a href="logout.php" class="quick-btn" style="color:#ef4444;border-color:#fca5a5;" onclick="event.preventDefault(); showLogoutModal();">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Déconnexion
            </a>
        </div>
    </div>

</main>
<!-- ===== LOGOUT MODAL ===== -->
<div class="modal-overlay" id="logoutModal">
    <div class="modal-card">
        <div class="modal-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </div>
        <div class="modal-title">Se déconnecter ?</div>
        <div class="modal-text">Êtes-vous sûr de vouloir quitter votre session administrateur ?</div>
        <div class="modal-footer">
            <button class="modal-btn btn-cancel" onclick="closeLogoutModal()">Annuler</button>
            <a href="logout.php" class="modal-btn btn-confirm" style="text-decoration:none;">Déconnecter</a>
        </div>
    </div>
</div>

<script>
    function showLogoutModal() {
        document.getElementById('logoutModal').classList.add('active');
    }
    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('active');
    }
    // Close on overlay click
    window.onclick = function(event) {
        const modal = document.getElementById('logoutModal');
        if (event.target == modal) closeLogoutModal();
    }
</script>
</body>
</html>
