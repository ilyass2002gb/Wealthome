<?php
/**
 * admin_properties.php — List all properties for management
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';
require_admin();

// Load all properties
$properties = db()->query('SELECT * FROM `local` ORDER BY created_at DESC')->fetchAll();

$adminName = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer Propriétés — Admin</title>
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-bg: #1a2035;
            --sidebar-w: 240px;
            --accent: #2179FF;
            --accent-h: #1E6DE5;
            --body-bg: #f3f4f9;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius-lg: 16px;
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--body-bg);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR (Reusable) ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }
        .sidebar-logo { padding: 28px 24px; font-size: 22px; font-weight: 700; color: #fff; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar-logo span { color: #60a5fa; }
        .sidebar-nav { flex: 1; padding: 20px 0; display: flex; flex-direction: column; gap: 4px; }
        .nav-item {
            display: flex; align-items: center; gap: 12px; padding: 12px 24px;
            color: #94a3b8; text-decoration: none; font-size: 14.5px; font-weight: 500;
            transition: .2s; border-left: 4px solid transparent;
        }
        .nav-item:hover { background: rgba(255,255,255,.05); color: #fff; }
        .nav-item.active { background: rgba(33, 121, 255, 0.1); color: #fff; border-left-color: #2179FF; }
        .sidebar-footer { padding: 20px 24px; border-top: 1px solid rgba(255,255,255,.08); }
        .btn-logout { color: #f87171; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; }

        /* ===== MAIN CONTENT ===== */
        .main { margin-left: var(--sidebar-w); flex: 1; padding: 40px; }

        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-top h1 { font-size: 26px; font-weight: 700; }
        .btn-primary {
            background: var(--accent); color: #fff; text-decoration: none;
            padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600;
            display: flex; align-items: center; gap: 8px; transition: .2s;
        }
        .btn-primary:hover { background: var(--accent-h); transform: translateY(-1px); }

        .table-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }
        thead th {
            text-align: left; background: #f8fafc; padding: 16px 20px;
            font-size: 12px; font-weight: 600; color: var(--text-muted);
            text-transform: uppercase; border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: 16px 20px; font-size: 14px; border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f8faff; }

        .prop-thumb { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; }
        .prop-title { font-weight: 600; color: var(--text-primary); }
        .prop-price { font-weight: 700; color: var(--accent); }

        .btn-mini {
            display: inline-flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 10px; border: 1.5px solid var(--border);
            background: #fff; color: var(--text-muted); cursor: pointer; transition: all .2s;
            text-decoration: none;
        }
        .btn-edit:hover {
            background: #eef2ff; border-color: #a5b4fc; color: var(--accent);
            transform: translateY(-2px);
        }
        .btn-delete:hover {
            background: #fef2f2; border-color: #fca5a5; color: #dc2626;
            transform: translateY(-2px);
        }

        .status-pill {
            padding: 2px 10px; border-radius: 99px; font-size: 11px; font-weight: 700;
            text-transform: uppercase;
        }
        .status-available { background: #dbeafe; color: #1e40af; }
        .status-sold { background: #071833; color: #ffffff; }

        @media (max-width: 768px) {
            .main { margin-left: 0; padding: 20px; }
            .sidebar { display: none; }
            .hide-mobile { display: none; }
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

<aside class="sidebar">
            <a href="#" class="logo">
                <img src="./assets/images/logo.png" width="190" height="28" alt="Wealthome">
            </a>
    <nav class="sidebar-nav">
        <a href="admin_dashboard.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="admin_add_property.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Ajouter Propriété
        </a>
        <a href="admin_properties.php" class="nav-item active">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Propriétés
        </a>
        <a href="admin_inquiries.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Demandes
        </a>
        <a href="index.php" class="nav-item" target="_blank">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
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

<main class="main">
    <div class="header-top">
        <h1>Toutes les Propriétés (<?= count($properties) ?>)</h1>
        <a href="admin_add_property.php" class="btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nouvelle Propriété
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Bien</th>
                    <th class="hide-mobile">Localisation</th>
                    <th>Prix</th>
                    <th class="hide-mobile">Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($properties as $p): ?>
                <tr id="prop-<?= $p['ID_Local'] ?>">
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img src="./assets/images/<?= htmlspecialchars($p['Photo'] ?: 'property-1.jpg') ?>" class="prop-thumb" onerror="this.src='./assets/images/property-1.jpg'">
                            <div>
                                <div class="prop-title"><?= htmlspecialchars($p['title']) ?></div>
                                <div style="font-size:12px;color:var(--text-muted);">#<?= (int)$p['number'] ?> &bull; <?= htmlspecialchars($p['Type']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="hide-mobile" style="color:var(--text-muted);font-size:13px;"><?= htmlspecialchars($p['address']) ?></td>
                    <td><div class="prop-price"><?= number_format((float)$p['Prix'], 2) ?> MAD</div></td>
                    <td class="hide-mobile">
                        <span class="status-pill status-<?= $p['status'] ?: 'available' ?>">
                            <?= $p['status'] ?: 'available' ?>
                        </span>
                    </td>
                    <td style="text-align:right;">
                        <div class="action-btns" style="justify-content:flex-end; display:flex; gap:8px;">
                            <a href="admin_edit_property.php?id=<?= $p['ID_Local'] ?>" class="btn-mini btn-edit" title="Modifier">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <button class="btn-mini btn-delete" title="Supprimer" onclick="deleteProp(<?= $p['ID_Local'] ?>)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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
    window.onclick = function(event) {
        const modal = document.getElementById('logoutModal');
        if (event.target == modal) closeLogoutModal();
    }

    async function deleteProp(id) {
        if (!confirm('Voulez-vous supprimer cette propriété ?')) return;
        try {
            const resp = await fetch('api/properties.php?id=' + id, { method: 'DELETE' });
            const data = await resp.json();
            if (data.success) {
                document.getElementById('prop-' + id).remove();
            } else { alert('Erreur: ' + data.error); }
        } catch(e) { alert('Erreur de connexion'); }
    }
</script>
</body>
</html>
