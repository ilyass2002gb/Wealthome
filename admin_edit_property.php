<?php
/**
 * admin_edit_property.php — Form to edit an existing property
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: admin_properties.php'); exit; }

$stmt = db()->prepare('SELECT * FROM `local` WHERE ID_Local = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { die('Propriété introuvable.'); }

$adminName = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Propriété — Admin</title>
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-bg: #1a2035; --sidebar-w: 240px; --accent: #2179FF; --accent-h: #1E6DE5;
            --body-bg: #f3f4f9; --card-bg: #ffffff; --text-primary: #1e293b; --text-muted: #64748b;
            --border: #e2e8f0; --radius-lg: 16px; --radius-md: 10px;
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }
        body { font-family: 'Inter', sans-serif; background: var(--body-bg); color: var(--text-primary); display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-w); background: var(--sidebar-bg); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; }
        .sidebar-logo { padding: 28px 24px; font-size: 22px; font-weight: 700; color: #fff; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar-logo span { color: #60a5fa; }
        .sidebar-nav { flex: 1; padding: 20px 0; display: flex; flex-direction: column; gap: 4px; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 24px; color: #94a3b8; text-decoration: none; font-size: 14.5px; font-weight: 500; transition: .2s; border-left: 4px solid transparent; }
        .nav-item:hover { background: rgba(255,255,255,.05); color: #fff; }
        .nav-item.active { background: rgba(33, 121, 255, 0.1); color: #fff; border-left-color: #2179FF; }
        .sidebar-footer { padding: 20px 24px; border-top: 1px solid rgba(255,255,255,.08); }
        .btn-logout { color: #f87171; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .main { margin-left: var(--sidebar-w); flex: 1; padding: 40px; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-top h1 { font-size: 26px; font-weight: 700; }
        .form-card { background: var(--card-bg); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); padding: 35px; max-width: 900px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 30px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: span 2; }
        label { font-size: 13.5px; font-weight: 600; color: #475569; }
        input, select, textarea { padding: 12px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-size: 14.5px; font-family: inherit; transition: .15s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(33, 121, 255, 0.1); }
        .upload-zone { border: 2px dashed #cbd5e1; padding: 40px; border-radius: var(--radius-lg); text-align: center; background: #f8fafc; cursor: pointer; transition: .2s; position: relative; }
        .upload-zone:hover { border-color: var(--accent); background: #f1f5f9; }
        .upload-zone p { font-size: 14px; color: var(--text-muted); margin-top: 10px; }
        #photo-preview { margin-top: 15px; max-height: 240px; border-radius: 8px; display: block; margin-inline: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-submit { background: var(--accent); color: #fff; border: none; padding: 14px 28px; border-radius: var(--radius-md); font-size: 15px; font-weight: 700; cursor: pointer; transition: .2s; width: 100%; }
        .btn-submit:hover { background: var(--accent-h); transform: translateY(-1px); }
        #msg { margin-top: 20px; font-size: 14px; text-align: center; font-weight: 600; }
        .success { color: #16a34a; }
        .error { color: #dc2626; }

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
        <a href="admin_dashboard.php" class="nav-item">Dashboard</a>
        <a href="admin_add_property.php" class="nav-item">Ajouter Propriété</a>
        <a href="admin_properties.php" class="nav-item active">Propriétés</a>
        <a href="admin_inquiries.php" class="nav-item">Demandes</a>
        <a href="index.php" class="nav-item" target="_blank">Voir le site</a>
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
        <h1>Modifier la Propriété #<?= (int)$p['number'] ?></h1>
        <a href="admin_properties.php" style="font-size: 14px; color: var(--accent); font-weight: 600;">&larr; Retour</a>
    </div>

    <div class="form-card">
        <div class="form-grid">
            <input type="hidden" id="p-id" value="<?= (int)$p['ID_Local'] ?>">
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" id="p-title" value="<?= htmlspecialchars($p['title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Prix (MAD) *</label>
                <input type="number" id="p-price" value="<?= (float)$p['Prix'] ?>" step="0.01">
            </div>
            <div class="form-group">
                <label>Type</label>
                <select id="p-type">
                    <option value="house" <?= $p['Type']=='house'?'selected':'' ?>>Maison</option>
                    <option value="apartment" <?= $p['Type']=='apartment'?'selected':'' ?>>Appartement</option>
                    <option value="villa" <?= $p['Type']=='villa'?'selected':'' ?>>Villa</option>
                    <option value="bungalow" <?= $p['Type']=='bungalow'?'selected':'' ?>>Bungalow</option>
                    <option value="townhome" <?= $p['Type']=='townhome'?'selected':'' ?>>Townhome</option>
                </select>
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" id="p-address" value="<?= htmlspecialchars($p['address']) ?>">
            </div>
            <div class="form-group">
                <label>Chambres</label>
                <input type="number" id="p-beds" value="<?= (int)$p['beds'] ?>">
            </div>
            <div class="form-group">
                <label>Bains</label>
                <input type="number" id="p-baths" value="<?= (int)$p['baths'] ?>">
            </div>
            <div class="form-group">
                <label>Surface (m²)</label>
                <input type="number" id="p-sqft" value="<?= (int)$p['sqft'] ?>">
            </div>
            <div class="form-group">
                <label>Badge</label>
                <input type="text" id="p-badge" value="<?= htmlspecialchars($p['badge']) ?>">
            </div>
            <div class="form-group full">
                <label>Description</label>
                <textarea id="p-desc" rows="4"><?= htmlspecialchars($p['Description']) ?></textarea>
            </div>
            <div class="form-group full">
                <label>Photo (laisser vide pour conserver l'actuelle)</label>
                <div class="upload-zone" onclick="document.getElementById('p-photo').click()">
                    <input type="file" id="p-photo" accept="image/*" style="display:none" onchange="previewImg(this)">
                    <img id="photo-preview" src="./assets/images/<?= htmlspecialchars($p['Photo'] ?: 'property-1.jpg') ?>" onerror="this.src='./assets/images/property-1.jpg'">
                    <p>Cliquez pour changer d'image</p>
                </div>
            </div>
        </div>
        <button class="btn-submit" onclick="submitProperty()">Mettre à jour la Propriété</button>
        <div id="msg"></div>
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

    function previewImg(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('photo-preview').src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }
    async function submitProperty() {
        const title = document.getElementById('p-title').value.trim();
        if (!title) { alert('Titre requis'); return; }
        const msgDiv = document.getElementById('msg');
        msgDiv.textContent = 'Enregistrement...';
        const fd = new FormData();
        fd.append('id',      document.getElementById('p-id').value);
        fd.append('title',   title);
        fd.append('price',   document.getElementById('p-price').value);
        fd.append('address', document.getElementById('p-address').value);
        fd.append('type',    document.getElementById('p-type').value);
        fd.append('beds',    document.getElementById('p-beds').value);
        fd.append('baths',   document.getElementById('p-baths').value);
        fd.append('sqft',    document.getElementById('p-sqft').value);
        fd.append('badge',   document.getElementById('p-badge').value);
        fd.append('description', document.getElementById('p-desc').value);
        const file = document.getElementById('p-photo').files[0];
        if (file) fd.append('photo', file);
        try {
            const resp = await fetch('api/properties.php', { method: 'POST', body: fd });
            const data = await resp.json();
            if (data.success) {
                msgDiv.className = 'success';
                msgDiv.textContent = '✅ Propriété mise à jour ! Redirection...';
                setTimeout(() => window.location.href = 'admin_properties.php', 1000);
            } else { 
                msgDiv.className = 'error'; 
                msgDiv.textContent = '❌ Erreur: ' + (data.error || 'Une erreur est survenue.'); 
            }
        } catch(e) { 
            msgDiv.className = 'error'; 
            msgDiv.textContent = '❌ Erreur de connexion ou réponse invalide.'; 
        }
    }
</script>
</body>
</html>
