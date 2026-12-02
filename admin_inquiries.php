<?php
/**
 * admin_inquiries.php — Manage client inquiries
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';
require_admin();

// Load all inquiries with property info
$inquiries = db()->query('
    SELECT c.ID_Client as id, c.Nom as client_name, c.email as client_email, c.Tel as client_phone, c.message, c.subject, c.status, c.created_at, c.property_id, l.title as property_title, l.number as property_number, l.Prix as property_price 
    FROM client c 
    LEFT JOIN `local` l ON c.property_id = l.ID_Local 
    ORDER BY CASE WHEN c.status = "new" THEN 0 ELSE 1 END, c.created_at DESC
')->fetchAll();

// Get counts for badges
$totalCount = count($inquiries);
$newCount = db()->query('SELECT COUNT(*) FROM client WHERE status = "new"')->fetchColumn();

$adminName = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de Contacts — Admin</title>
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
            
            --status-new-bg: #fef2f2;
            --status-new-border: #ef4444;
            --status-read-bg: #f0fdf4;
            --status-read-border: #22c55e;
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
        .btn-logout { color: #f87171; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; cursor: pointer; }

        /* ===== MAIN CONTENT ===== */
        .main { margin-left: var(--sidebar-w); flex: 1; padding: 40px; }
        .header-top { display: flex; align-items: center; gap: 15px; margin-bottom: 35px; }
        .header-top h1 { font-size: 28px; font-weight: 800; color: #1e293b; }
        .header-badge { background: #3b82f6; color: #fff; padding: 2px 10px; border-radius: 99px; font-size: 14px; font-weight: 700; }

        .inquiry-grid { display: flex; flex-direction: column; gap: 24px; max-width: 1200px; }
        
        .inquiry-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 24px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            display: flex;
            gap: 20px;
            transition: transform 0.2s ease;
            position: relative;
        }
        
        /* Status Highlighting */
        .status-new { border: 1px solid #fecaca; border-left: 6px solid #ef4444; background: #fef2f2; }
        .status-read { border: 1px solid #bbf7d0; border-left: 6px solid #22c55e; background: #f0fdf4; }

        .card-content { flex: 1; display: flex; flex-direction: column; }
        .property-meta { font-size: 11px; font-weight: 800; color: #3b82f6; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .card-subject { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
        
        .client-details { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px; font-size: 13.5px; }
        .detail-item strong { color: #1e293b; font-weight: 600; }
        .detail-item span { color: #64748b; margin-left: 4px; }

        .message-quote-box {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
            color: #475569;
            font-style: italic;
            font-size: 14.5px;
            line-height: 1.6;
        }

        .status-label-bottom {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            width: fit-content;
        }
        .status-label-new { background: #fee2e2; color: #ef4444; }
        .status-label-read { background: #dcfce7; color: #22c55e; }

        /* Action Stack (Right Side) */
        .side-actions { width: 180px; display: flex; flex-direction: column; justify-content: flex-start; gap: 10px; flex-shrink: 0; }
        .btn-stack {
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            width: 100%;
        }
        .btn-stack:hover { border-color: #cbd5e1; background: #f8fafc; transform: translateY(-1px); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .btn-stack.btn-primary-ghost { color: #1e293b; }
        .btn-stack.confirm-order { background: #fff; border-color: #3b82f6; color: #3b82f6; }
        .btn-stack.confirm-order:hover { background: #eff6ff; }
        .btn-stack.btn-danger { color: #ef4444; }
        .btn-stack.btn-danger:hover { background: #fef2f2; border-color: #fecaca; }

        .nav-count {
            background: #ef4444; color: #fff; font-size: 10px; font-weight: 700;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin-left: auto;
        }

        /* ===== CUSTOM MODAL ===== */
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
        .modal-icon { width: 56px; height: 56px; border-radius: 50%; background: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .modal-title { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .modal-text { color: #64748b; font-size: 14.5px; line-height: 1.5; margin-bottom: 24px; }
        .modal-footer { display: flex; gap: 12px; justify-content: center; }
        .modal-btn { padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; transition: .2s; }
        .btn-confirm { background: #ef4444; color: #fff; }
        .btn-cancel { background: #f1f5f9; color: #64748b; }

        @media (max-width: 768px) {
            .main { margin-left: 0; padding: 20px; }
            .sidebar { display: none; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <a href="index.php" style="text-decoration:none; color:inherit;">
             <img src="./assets/images/logo.png" width="190" height="28" alt="Wealthome">
        </a>
    </div>
    <nav class="sidebar-nav">
        <a href="admin_dashboard.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="admin_add_property.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Ajouter Propriété
        </a>
        <a href="admin_properties.php" class="nav-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Propriétés
        </a>
        <a href="admin_inquiries.php" class="nav-item active">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Demandes
            <?php if ($newCount > 0): ?>
                <span class="nav-count"><?= $newCount ?></span>
            <?php endif; ?>
        </a>
        <a href="index.php" class="nav-item" target="_blank">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            Voir le site
        </a>
    </nav>
    <div class="sidebar-footer">
        <a class="btn-logout" onclick="showLogoutModal()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Déconnexion
        </a>
    </div>
</aside>

<main class="main">
    <div class="header-top">
        <h1>Demandes de Clients</h1>
        <span class="header-badge"><?= $totalCount ?></span>
    </div>

    <div class="inquiry-grid">
        <?php if (empty($inquiries)): ?>
            <div style="text-align:center; padding: 40px; color: var(--text-muted);">Aucune demande reçue pour le moment.</div>
        <?php endif; ?>

        <?php foreach ($inquiries as $i): ?>
        <div class="inquiry-card status-<?= $i['status'] ?>" id="inquiry-<?= $i['id'] ?>">
            <div class="card-content">
                <?php if ($i['property_title']): ?>
                    <div class="property-meta">Propriété #<?= $i['property_number'] ?> : <?= htmlspecialchars($i['property_title']) ?></div>
                <?php endif; ?>
                
                <h2 class="card-subject"><?= htmlspecialchars($i['subject']) ?></h2>

                <div class="client-details">
                    <div class="detail-item"><strong>Client:</strong> <span><?= htmlspecialchars($i['client_name']) ?></span></div>
                    <div class="detail-item"><strong>Email:</strong> <span><?= htmlspecialchars($i['client_email']) ?></span></div>
                    <div class="detail-item"><strong>Tel:</strong> <span><?= htmlspecialchars($i['client_phone']) ?></span></div>
                    <div class="detail-item"><strong>Date:</strong> <span><?= date('d M Y - H:i', strtotime($i['created_at'])) ?></span></div>
                </div>

                <div class="message-quote-box">
                    " <?= nl2br(htmlspecialchars($i['message'])) ?> "
                </div>

                <div class="status-label-bottom status-label-<?= $i['status'] ?>" id="pill-<?= $i['id'] ?>">
                    <?= $i['status'] === 'new' ? 'Nouvelle' : 'Lue' ?>
                </div>
            </div>

            <div class="side-actions" id="actions-<?= $i['id'] ?>">
                <?php if ($i['status'] === 'new'): ?>
                    <button class="btn-stack" id="btn-read-<?= $i['id'] ?>" onclick="markRead(<?= $i['id'] ?>, <?= $i['property_id'] ?: 'null' ?>, <?= $i['property_price'] ?: 0 ?>)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Marquer comme lue
                    </button>
                <?php else: ?>
                    <?php if ($i['property_id']): ?>
                        <button class="btn-stack confirm-order" id="btn-confirm-<?= $i['id'] ?>" onclick="confirmPurchase(<?= $i['id'] ?>, <?= $i['property_id'] ?>, <?= $i['property_price'] ?: 0 ?>)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Confirmer achat
                        </button>
                    <?php endif; ?>
                <?php endif; ?>

                <a href="mailto:<?= htmlspecialchars($i['client_email']) ?>?subject=RE: <?= urlencode($i['subject']) ?>" class="btn-stack btn-primary-ghost">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    Répondre
                </a>

                <button class="btn-stack btn-danger" onclick="deleteInquiry(<?= $i['id'] ?>)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    Supprimer
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<!-- ===== LOGOUT MODAL ===== -->
<div class="modal-overlay" id="logoutModal">
    <div class="modal-card">
        <div class="modal-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </div>
        <div class="modal-title">Se déconnecter ?</div>
        <div class="modal-text">Êtes-vous sûr de vouloir quitter votre session administrateur ?</div>
        <div class="modal-footer">
            <button class="modal-btn btn-cancel" onclick="closeLogoutModal()">Annuler</button>
            <a href="logout.php" class="modal-btn btn-confirm" style="text-decoration:none;">Déconnecter</a>
        </div>
    </div>
</div>

<!-- ===== PAYMENT MODAL ===== -->
<div class="modal-overlay" id="paymentModal">
    <div class="modal-card">
        <div class="modal-title">Confirmer l'Achat et le Paiement</div>
        <div class="modal-text">Entrez les détails du paiement pour confirmer la vente.</div>
        <input type="hidden" id="payInquiryId">
        <input type="hidden" id="payPropId">
        <div style="text-align: left; margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Montant ($)</label>
            <input type="number" id="payAmount" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>
        <div style="text-align: left; margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Méthode de Paiement</label>
            <select id="payMethod" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <option value="virement">Virement Bancaire</option>
                <option value="carte">Carte de Crédit</option>
                <option value="espece">Espèces</option>
                <option value="cheque">Chèque</option>
            </select>
        </div>
        <div class="modal-footer">
            <button class="modal-btn btn-cancel" onclick="closePaymentModal()">Annuler</button>
            <button class="modal-btn btn-confirm" style="background:#22c55e;" onclick="submitPayment()">Confirmer & Encaisser</button>
        </div>
    </div>
</div>

<script>
    function showLogoutModal() { document.getElementById('logoutModal').classList.add('active'); }
    function closeLogoutModal() { document.getElementById('logoutModal').classList.remove('active'); }
    window.onclick = function(event) { 
        if (event.target == document.getElementById('logoutModal')) closeLogoutModal(); 
        if (event.target == document.getElementById('paymentModal')) closePaymentModal();
    }

    async function markRead(id, propId, price) {
        try {
            const resp = await fetch(`api/inquiries.php?action=mark_read&id=${id}`, { method: 'POST' });
            const data = await resp.json();
            if (data.success) {
                const card = document.getElementById(`inquiry-${id}`);
                card.classList.remove('status-new');
                card.classList.add('status-read');
                
                const pill = document.getElementById(`pill-${id}`);
                pill.classList.remove('status-label-new');
                pill.classList.add('status-label-read');
                pill.innerText = 'Lue';
                
                const btnRead = document.getElementById(`btn-read-${id}`);
                if (btnRead) btnRead.remove();

                // Dynamically add "Confirmer achat" button if linked to property
                if (propId) {
                    const sideActions = document.getElementById(`actions-${id}`);
                    const confirmBtn = document.createElement('button');
                    confirmBtn.className = 'btn-stack confirm-order';
                    confirmBtn.innerHTML = `
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Confirmer achat
                    `;
                    confirmBtn.id = `btn-confirm-${id}`;
                    confirmBtn.onclick = () => confirmPurchase(id, propId, price);
                    sideActions.prepend(confirmBtn);
                }
            } else { alert('Erreur: ' + data.error); }
        } catch(e) { alert('Erreur de connexion'); }
    }

    function confirmPurchase(inquiryId, propId, price) {
        document.getElementById('payInquiryId').value = inquiryId;
        document.getElementById('payPropId').value = propId;
        document.getElementById('payAmount').value = price || '';
        document.getElementById('paymentModal').classList.add('active');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.remove('active');
    }

    async function submitPayment() {
        const inquiryId = document.getElementById('payInquiryId').value;
        const propId = document.getElementById('payPropId').value;
        const amount = document.getElementById('payAmount').value;
        const method = document.getElementById('payMethod').value;

        if (!amount || amount <= 0) {
            alert('Veuillez entrer un montant valide.');
            return;
        }

        try {
            const resp = await fetch('api/payments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ inquiry_id: inquiryId, property_id: propId, amount, method })
            });
            const data = await resp.json();
            if (data.success) {
                closePaymentModal();
                const btn = document.getElementById(`btn-confirm-${inquiryId}`);
                if (btn) {
                    btn.innerHTML = `
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Vendu & Payé
                    `;
                    btn.style.background = '#dcfce7';
                    btn.style.color = '#166534';
                    btn.style.borderColor = '#bbf7d0';
                    btn.onclick = null;
                }
            } else { alert('Erreur: ' + data.error); }
        } catch(e) { alert('Erreur de connexion'); }
    }

    async function deleteInquiry(id) {
        if (!confirm('Voulez-vous supprimer cette demande ?')) return;
        try {
            const resp = await fetch(`api/inquiries.php?id=${id}`, { method: 'DELETE' });
            const data = await resp.json();
            if (data.success) {
                document.getElementById(`inquiry-${id}`).remove();
            } else { alert('Erreur: ' + data.error); }
        } catch(e) { alert('Erreur de connexion'); }
    }
</script>
</body>
</html>
