<?php
/**
 * admin_add_property.php — Form to add a new property
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';
require_admin();

$adminName = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Propriété — Admin</title>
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
            --radius-md: 10px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.1);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05);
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

        .form-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 35px;
            max-width: 900px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 30px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: span 2; }

        label { font-size: 13.5px; font-weight: 600; color: #475569; }
        input, select, textarea {
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            font-size: 14.5px;
            font-family: inherit;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(33, 121, 255, 0.1);
        }

        .upload-zone {
            border: 2px dashed #cbd5e1;
            padding: 40px;
            border-radius: var(--radius-lg);
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: .2s;
        }
        .upload-zone:hover { border-color: var(--accent); background: #f1f5f9; }
        .upload-zone p { font-size: 14px; color: var(--text-muted); margin-top: 10px; }
        #photo-preview { margin-top: 15px; max-height: 200px; border-radius: 8px; display: none; margin-inline: auto; }

        .btn-submit {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: var(--radius-md);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            width: 100%;
        }
        .btn-submit:hover { background: var(--accent-h); transform: translateY(-1px); }

        #msg { margin-top: 20px; font-size: 14px; text-align: center; font-weight: 600; }
        .success { color: #16a34a; }
        .error { color: #dc2626; }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .main { margin-left: 0; padding: 20px; }
            .sidebar { display: none; }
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
        <a href="admin_add_property.php" class="nav-item active">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Ajouter Propriété
        </a>
        <a href="admin_properties.php" class="nav-item">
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
        <h1>Nouvelle Propriété</h1>
    </div>

    <div class="form-card">
        <div class="form-grid">
            <div class="form-group">
                <label>Titre de la propriété *</label>
                <input type="text" id="p-title" placeholder="Villa Royale avec Vue sur Mer" required>
            </div>
            <div class="form-group">
                <label>Prix (MAD) *</label>
                <input type="number" id="p-price" placeholder="4500000.00" step="0.01">
            </div>
            <div class="form-group">
                <label>Type de bien</label>
                <select id="p-type">
                    <option value="house">Maison</option>
                    <option value="apartment">Appartement</option>
                    <option value="villa">Villa</option>
                    <option value="bungalow">Bungalow</option>
                    <option value="townhome">Townhome</option>
                </select>
            </div>
            <div class="form-group">
                <label>Adresse complète</label>
                <input type="text" id="p-address" placeholder="Rue Mohamed V, Casablanca">
            </div>
            <div class="form-group">
                <label>Chambres</label>
                <input type="number" id="p-beds" value="0" min="0">
            </div>
            <div class="form-group">
                <label>Salles de bain</label>
                <input type="number" id="p-baths" value="0" min="0">
            </div>
            <div class="form-group">
                <label>Surface (m²)</label>
                <input type="number" id="p-sqft" value="0" min="0">
            </div>
            <div class="form-group">
                <label>Badge (ex: Hot, New)</label>
                <input type="text" id="p-badge" value="New">
            </div>
            <div class="form-group full">
                <label>Description (optionnel)</label>
                <textarea id="p-desc" rows="4" placeholder="Description détaillée du bien..."></textarea>
            </div>
            <div class="form-group full">
                <label>Photo de couverture</label>
                <div class="upload-zone" onclick="document.getElementById('p-photo').click()">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p>Cliquez pour choisir une image</p>
                    <input type="file" id="p-photo" accept="image/*" style="display:none" onchange="previewImg(this)">
                    <img id="photo-preview" alt="Preview">
                </div>
            </div>
        </div>

        <button class="btn-submit" onclick="submitProperty()">Enregistrer la Propriété</button>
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
        const preview = document.getElementById('photo-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    async function submitProperty() {
        const title = document.getElementById('p-title').value.trim();
        if (!title) { alert('Titre requis.'); return; }

        const msgDiv = document.getElementById('msg');
        msgDiv.className = ''; msgDiv.textContent = 'Enregistrement en cours...';

        const fd = new FormData();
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
                msgDiv.textContent = '✅ Propriété ajoutée avec succès ! Redirection...';
                setTimeout(() => window.location.href = 'admin_dashboard.php', 1500);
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
