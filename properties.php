<?php
/**
 * properties.php — صفحة كل العقارات (مرتبطة بقاعدة البيانات)
 */
require_once __DIR__ . '/config/lang.php';
require_once __DIR__ . '/config/db.php';

$properties = db()->query(
    'SELECT * FROM `local` WHERE status="available" OR status IS NULL ORDER BY number ASC, ID_Local ASC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties - Wealthome</title>
    <meta name="description" content="Browse our full collection of premium properties available for sale.">
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <script defer src="./assets/js/script.js"></script>
    <style>
        .props-hero {
            background: linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);
            padding: 100px 0 50px; text-align: center; color: #fff;
        }
        .props-hero h1 { font-size: clamp(28px,5vw,48px); font-weight:700; margin-bottom:14px; }
        .props-hero p  { font-size:16px; color:rgba(255,255,255,.7); max-width:520px; margin:0 auto; }
        .filter-bar {
            background:#fff; padding:18px 0; box-shadow:0 2px 12px rgba(0,0,0,.06);
            position:sticky; top:0; z-index:100;
        }
        .filter-bar .container { display:flex; gap:12px; flex-wrap:wrap; align-items:center; }
        .filter-bar select, .filter-bar input {
            border:1.5px solid #e0e0e0; border-radius:8px; padding:9px 14px;
            font-size:13px; font-family:'Montserrat',sans-serif; color:#333;
        }
        .filter-bar select:focus, .filter-bar input:focus { outline:none; border-color:#2179FF; }
        .results-count { font-size:13px; color:#888; margin-left:auto; }
        .props-grid-section { padding:60px 0; background:#f9f9f9; }

        /* تنسيق عصري للبطاقة */
        .card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        .card-banner { position: relative; overflow: hidden; }
        .card-banner .img-holder { aspect-ratio: 585 / 390; }
        .badge-container {
            position: absolute;
            top: 15px;
            left: 15px;
            display: flex;
            gap: 8px;
            z-index: 2;
        }
        .badge-number {
            background: #2179FF;
            color: #fff;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 8px rgba(33, 121, 255, 0.3);
        }
        .badge-new {
            background: rgba(33, 121, 255, 0.9);
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(4px);
        }
        .card-content { padding: 24px; flex-grow: 1; display: flex; flex-direction: column; }
        .card-price {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
            display: block;
        }
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            text-decoration: none;
            transition: color 0.2s;
        }
        .card-title:hover { color: #2179FF; }
        .card-addr {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
            font-style: normal;
        }
        .card-divider {
            border: 0;
            border-top: 1px solid #f1f5f9;
            margin: 0 0 20px 0;
        }
        .card-meta-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }
        .meta-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            text-align: center;
        }
        .meta-icon {
            font-size: 20px;
            color: #334155;
            font-weight: 600;
        }
        .meta-text {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }
        .inquire-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            background: #2179FF;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: auto;
        }
        .inquire-btn:hover {
            background: #1E6DE5;
            box-shadow: 0 8px 20px rgba(33, 121, 255, 0.3);
            transform: translateY(-2px);
        }

        .inquiry-overlay {
            display:none; position:fixed; inset:0; background:rgba(0,0,0,.55);
            z-index:9999; align-items:center; justify-content:center; backdrop-filter:blur(4px);
        }
        .inquiry-overlay.active { display:flex; }
        .inquiry-modal {
            background:#fff; border-radius:16px; padding:36px 32px 28px;
            max-width:480px; width:94%; position:relative;
            box-shadow:0 20px 60px rgba(0,0,0,.22); animation:slideUp .3s ease;
        }
        @keyframes slideUp { from{transform:translateY(40px);opacity:0}to{transform:translateY(0);opacity:1} }
        .inquiry-modal h2 {
            font-size:20px; font-weight:700; margin-bottom:6px;
            background:linear-gradient(135deg,#1E6DE5,#2179FF);
            -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent;
        }
        .inquiry-modal .modal-subtitle { font-size:13px; color:#888; margin-bottom:20px; }
        .inquiry-modal label { display:block; font-size:13px; font-weight:600; color:#444; margin-bottom:4px; }
        .inquiry-modal input, .inquiry-modal textarea {
            width:100%; border:1.5px solid #e0e0e0; border-radius:8px; padding:10px 12px;
            font-size:14px; font-family:'Montserrat',sans-serif; margin-bottom:14px;
            transition:border-color .2s; box-sizing:border-box;
        }
        .inquiry-modal input:focus, .inquiry-modal textarea:focus { outline:none; border-color:#2179FF; }
        .inquiry-modal textarea { resize:vertical; min-height:80px; }
        .modal-submit-btn {
            width:100%; padding:12px; background:linear-gradient(135deg,#1E6DE5,#2179FF);
            color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:700;
            cursor:pointer; transition:opacity .2s;
        }
        .modal-submit-btn:hover { opacity:.88; }
        .modal-close { position:absolute; top:14px; right:18px; font-size:22px; background:none; border:none; cursor:pointer; color:#aaa; }
        .modal-close:hover { color:#333; }
        .modal-success { display:none; text-align:center; padding:20px 0; }
        .modal-success .success-icon { font-size:48px; color:#22c55e; margin-bottom:12px; }
        .modal-success h3 { font-size:18px; font-weight:700; margin-bottom:6px; }
        /* Sélecteur de langue */
        .lang-sw{position:relative;display:flex;align-items:center;margin-right:16px;}
        .lang-trigger{font-size:22px;line-height:1;cursor:pointer;user-select:none;transition:transform .2s;}
        .lang-sw:hover .lang-trigger{transform:rotate(15deg);}
        .lang-sw:hover .lang-menu{opacity:1;visibility:visible;transform:translateY(0);}
        .lang-menu{display:block;opacity:0;visibility:hidden;position:absolute;top:calc(100% + 12px);right:0;background:#fff;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.15);overflow:hidden;min-width:145px;z-index:2000;padding:6px 0;transform:translateY(-8px);transition:opacity .2s ease,transform .2s ease,visibility .2s;}
        .lang-menu::before{content:'';position:absolute;top:-6px;right:10px;width:12px;height:12px;background:#fff;transform:rotate(45deg);box-shadow:-2px -2px 5px rgba(0,0,0,.05);}
        .lang-menu a{display:flex;align-items:center;gap:10px;padding:11px 18px;font-size:13px;font-weight:600;color:#333;text-decoration:none;font-family:'Montserrat',sans-serif;transition:background .15s,color .15s;position:relative;z-index:1;background:#fff;}
        .lang-menu a:hover,.lang-menu a.active{background:rgba(33,121,255,.08);color:#2179FF;}
    </style>
</head>
<body>
    <header class="header active" data-header>
        <div class="container">
            <a href="index.php" class="logo"><img src="./assets/images/logo.png" width="190" height="28" alt="Wealthome"></a>
            <nav class="navbar" data-navbar>
                <ul class="navbar-list">
                    <li><a href="index.php"      class="navbar-link label-medium"><?= __('home') ?></a></li>
                    <li><a href="about.php"      class="navbar-link label-medium"><?= __('about') ?></a></li>
                    <li><a href="properties.php" class="navbar-link label-medium active"><?= __('properties') ?></a></li>
                    <li><a href="contact.php"    class="navbar-link label-medium"><?= __('contact') ?></a></li>
                </ul>

            </nav>
            <div class="lang-sw">
                <span class="lang-trigger">🌐</span>
                <div class="lang-menu">
                    <a href="?lang=en" <?= $lang==='en' ? 'class="active"' : '' ?>>🇬🇧 English</a>
                    <a href="?lang=fr" <?= $lang==='fr' ? 'class="active"' : '' ?>>🇫🇷 Français</a>
                    <a href="?lang=ar" <?= $lang==='ar' ? 'class="active"' : '' ?>>🇸🇦 عربي</a>
                </div>
            </div>
            <button class="nav-toggle-btn icon-btn" aria-label="toggle navbar" data-nav-toggler>
                <span class="material-symbols-rounded open">menu</span>
                <span class="material-symbols-rounded close">close</span>
            </button>
        </div>
    </header>

    <main>
        <section class="props-hero">
            <div class="container">
                <h1><?= __('browse_all') ?></h1>
                <p><?= __('browse_desc') ?></p>
            </div>
        </section>

        <div class="filter-bar">
            <div class="container">
                <span style="font-size:13px;font-weight:600;color:#555;"><?= __('filter') ?></span>
                <select id="filterBeds" onchange="filterProperties()">
                    <option value="0"><?= __('any_beds') ?></option>
                    <option value="3"><?= __('3_beds') ?></option>
                    <option value="5"><?= __('5_beds') ?></option>
                    <option value="8"><?= __('8_beds') ?></option>
                </select>
                <input type="text" id="filterSearch" placeholder="<?= __('search_by_name') ?>" oninput="filterProperties()">
                <span class="results-count" id="resultsCount"><?= count($properties) ?> properties</span>
            </div>
        </div>

        <section class="props-grid-section">
            <div class="container">
                <div class="property-list" id="propsGrid">
                    <?php foreach ($properties as $prop): ?>
                    <?php
                        $photoSrc = './assets/images/' . htmlspecialchars($prop['Photo'] ?? 'property-1.jpg');
                        $id    = (int)$prop['ID_Local'];
                        $num   = (int)($prop['number'] ?? 0);
                        $title = htmlspecialchars($prop['title'] ?? 'Property');
                        $price = number_format((float)($prop['Prix'] ?? 0), 2);
                        $addr  = htmlspecialchars($prop['address'] ?? '');
                        $beds  = (int)($prop['beds']  ?? 0);
                        $baths = (int)($prop['baths'] ?? 0);
                        $sqft  = number_format((int)($prop['sqft'] ?? 0));
                        $badge = htmlspecialchars($prop['badge'] ?? '');
                    ?>
                    <div class="card"
                         data-beds="<?= $beds ?>"
                         data-name="<?= strtolower($title) ?>">
                        <div class="card-banner">
                            <figure class="img-holder">
                                <img src="<?= $photoSrc ?>" width="585" height="390" alt="<?= $title ?>" class="img-cover"
                                     onerror="this.src='./assets/images/property-1.jpg'">
                            </figure>
                            
                            <div class="badge-container">
                                <?php if ($num): ?>
                                    <span class="badge-number">#<?= $num ?></span>
                                <?php endif; ?>
                                <?php if (strtolower($badge) === 'new'): ?>
                                    <span class="badge-new">New</span>
                                <?php elseif ($badge): ?>
                                    <span class="badge-new"><?= $badge ?></span>
                                <?php endif; ?>
                            </div>

                            <a href="https://wa.me/212689242123?text=Hello, I'm interested in the property: <?= urlencode($title) ?>" 
                               class="icon-btn whatsapp-btn" 
                               aria-label="Contact on WhatsApp" 
                               target="_blank">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                        </div>
                        <div class="card-content">
                            <span class="card-price">$<?= $price ?></span>
                            <a href="#" class="card-title"><?= $title ?></a>
                            <address class="card-addr"><?= $addr ?></address>
                            
                            <hr class="card-divider">

                            <div class="card-meta-list">
                                <div class="meta-item">
                                    <span class="material-symbols-rounded meta-icon">bed</span>
                                    <span class="meta-text"><?= $beds ?> <?= __('bed') ?></span>
                                </div>
                                <div class="meta-item">
                                    <span class="material-symbols-rounded meta-icon">bathtub</span>
                                    <span class="meta-text"><?= $baths ?> <?= __('bath') ?></span>
                                </div>
                                <div class="meta-item">
                                    <span class="material-symbols-rounded meta-icon">straighten</span>
                                    <span class="meta-text"><?= $sqft ?> <?= __('sqft') ?></span>
                                </div>
                            </div>

                            <button class="inquire-btn"
                                    onclick="openInquiry(<?= $id ?>, <?= $num ?>, '<?= addslashes($title) ?>')">
                                <span class="material-symbols-rounded" style="font-size: 20px;">mail</span>
                                I'm Interested
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-brand">
                    <a href="index.php" class="logo"><img src="./assets/images/logo.png" width="190" height="28" alt="wealthome"></a>
                    <p class="body-medium footer-text"><?= __('footer_text') ?></p>
                </div>
                <nav class="footer-nav" aria-labelledby="fn1">
                    <p class="title-small footer-list-title" id="fn1"><?= __('quick_links') ?></p>
                    <ul class="footer-list">
                        <li><a href="index.php"      class="body-medium footer-link"><?= __('home') ?></a></li>
                        <li><a href="about.php"      class="body-medium footer-link"><?= __('about') ?></a></li>
                        <li><a href="properties.php" class="body-medium footer-link"><?= __('properties') ?></a></li>
                        <li><a href="contact.php"    class="body-medium footer-link"><?= __('contact') ?></a></li>
                        
                    </ul>
                </nav>
                 <nav class="footer-nav" aria-labelledby="nav-label-3">
                    <p class="title-small footer-list-title" id="nav-label-3"><?= __('get_in_touch') ?></p>

                    <ul class="footer-list">
                        <li>
                            <a href="#" class="body-medium footer-link">hello@wealthome.com</a>
                        </li>
                        <li>
                            <address class="address body-medium">4140 Ilyass Elkhallouki, New United States 31134
                            </address>
                        </li>
                        <li>
                            <ul class="social-list">
                                <li>
                                    <a href="#" class="social-link">
                                        <img src="./assets/images/facebook.svg" alt="facebook">
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="social-link">
                                        <img src="./assets/images/twitter.svg" alt="twitter">
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="social-link">
                                        <img src="assets/images/insta.svg" alt="instagram">
                                    </a>
                                </li>
                              


                            </ul>
                             <li>
                                    <a href="login.php" class="body-medium footer-link" style="display: flex; align-items: center; gap: 6px;">
                                        <span class="material-symbols-rounded" style="font-size: 18px;">key</span> <?= __('login') ?>
                                    </a>
                        </li>
                    </ul>

                </nav>

            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p class="copyright body-medium"><?= __('copyright') ?></p>
            </div>
        </div>
    </footer>

    <!-- نافذة الاستفسار المنبثقة -->
    <div class="inquiry-overlay" id="inquiryOverlay" role="dialog" aria-modal="true">
        <div class="inquiry-modal">
            <button class="modal-close" onclick="closeInquiry()">&times;</button>
            <div id="modalFormView">
                <h2 id="modalTitle">Property Inquiry</h2>
                <p class="modal-subtitle" id="modalSubtitle">Fill in your details below.</p>
                <label for="inq-name">Full Name *</label>
                <input type="text" id="inq-name" placeholder="Your full name">
                <label for="inq-email">Email *</label>
                <input type="email" id="inq-email" placeholder="your@email.com">
                <label for="inq-phone">Phone</label>
                <input type="tel" id="inq-phone" placeholder="+212 6XX XXX XXX">
                <label for="inq-message">Message</label>
                <textarea id="inq-message" placeholder="Tell us more..."></textarea>
                <button class="modal-submit-btn" onclick="submitInquiry()">Send Inquiry &rarr;</button>
            </div>
            <div class="modal-success" id="modalSuccessView">
                <div class="success-icon">&#10003;</div>
                <h3>Inquiry Sent!</h3>
                <p>Thank you! We received your interest in <strong id="successPropName"></strong>. We'll contact you soon.</p>
                <button class="modal-submit-btn" style="margin-top:18px;" onclick="closeInquiry()">Close</button>
            </div>
        </div>
    </div>

    <script>
        let currentPropId = null, currentPropNum = null, currentPropName = null;

        function openInquiry(id, num, name) {
            currentPropId = id; currentPropNum = num; currentPropName = name;
            document.getElementById('modalTitle').textContent    = (num ? 'Property #' + num + ' – ' : '') + 'Inquiry';
            document.getElementById('modalSubtitle').textContent = 'Interested in "' + name + '"? We\'ll reply quickly.';
            document.getElementById('modalFormView').style.display    = 'block';
            document.getElementById('modalSuccessView').style.display = 'none';
            ['inq-name','inq-email','inq-phone','inq-message'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('inquiryOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeInquiry() {
            document.getElementById('inquiryOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }
        document.getElementById('inquiryOverlay').addEventListener('click', function(e){ if(e.target===this) closeInquiry(); });
        document.addEventListener('keydown', e => { if(e.key==='Escape') closeInquiry(); });

        async function submitInquiry() {
            const name    = document.getElementById('inq-name').value.trim();
            const email   = document.getElementById('inq-email').value.trim();
            const phone   = document.getElementById('inq-phone').value.trim();
            const message = document.getElementById('inq-message').value.trim();
            if (!name || !email) { alert('Please fill in your name and email.'); return; }
            try {
                const resp = await fetch('api/inquiries.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, phone, message, property_id: currentPropId, subject: 'Inquiry for ' + currentPropName })
                });
                const data = await resp.json();
                if (data.success) {
                    document.getElementById('modalFormView').style.display    = 'none';
                    document.getElementById('modalSuccessView').style.display = 'block';
                    document.getElementById('successPropName').textContent    = currentPropName;
                } else { alert('Error: ' + data.error); }
            } catch(e) { alert('Network error. Please try again.'); }
        }

        function filterProperties() {
            const minBeds = parseInt(document.getElementById('filterBeds').value) || 0;
            const search  = document.getElementById('filterSearch').value.toLowerCase();
            const cards   = document.querySelectorAll('#propsGrid .card');
            let visible   = 0;
            cards.forEach(card => {
                const beds = parseInt(card.dataset.beds) || 0;
                const name = (card.dataset.name || '');
                const show = beds >= minBeds && name.includes(search);
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            document.getElementById('resultsCount').textContent = visible + ' propert' + (visible===1?'y':'ies');
        }
    </script>
</body>
</html>
