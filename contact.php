<?php
/**
 * contact.php — صفحة الاتصال (يتم الحفظ في قاعدة البيانات عبر واجهة برمجة التطبيقات)
 */
require_once __DIR__ . '/config/lang.php';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Wealthome</title>
    <meta name="description" content="Get in touch with Wealthome – your trusted real estate partner.">
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <script defer src="./assets/js/script.js"></script>
    <style>
        
        .contact-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 100px 0 60px; text-align: center; color: #fff;
        }
        .contact-hero h1 { font-size: clamp(28px,5vw,48px); font-weight:700; margin-bottom:14px; }
        .contact-hero p  { font-size:16px; color:rgba(255,255,255,.7); max-width:500px; margin:0 auto; }
        .contact-section { padding: 70px 0; background: #f9f9f9; }
        .contact-grid { display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:start; }
        @media(max-width:768px){ .contact-grid { grid-template-columns:1fr; } }
        .contact-info h2 { font-size:26px; font-weight:700; margin-bottom:10px; color:#1a1a2e; }
        .contact-info p  { color:#666; font-size:14px; line-height:1.8; margin-bottom:30px; }
        .info-item { display:flex; align-items:flex-start; gap:16px; margin-bottom:22px; }
        .info-icon {
            width:46px; height:46px; border-radius:12px; flex-shrink:0;
            background:linear-gradient(135deg,#1E6DE5,#2179FF);
            display:flex; align-items:center; justify-content:center; color:#fff; font-size:20px;
        }
        .info-text strong { display:block; font-size:14px; font-weight:700; color:#1a1a2e; }
        .info-text span   { font-size:13px; color:#666; }
        .contact-form-card { background:#fff; border-radius:16px; padding:36px 32px; box-shadow:0 10px 40px rgba(0,0,0,.08); }
        .contact-form-card h3 {
            font-size:20px; font-weight:700; margin-bottom:22px;
            background:linear-gradient(135deg,#1E6DE5,#2179FF);
            -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent;
        }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        @media(max-width:500px){ .form-row { grid-template-columns:1fr; } }
        .form-group { margin-bottom:16px; }
        .form-group label { display:block; font-size:13px; font-weight:600; color:#444; margin-bottom:5px; }
        .form-group input, .form-group textarea, .form-group select {
            width:100%; border:1.5px solid #e0e0e0; border-radius:8px; padding:11px 13px;
            font-size:14px; font-family:'Montserrat',sans-serif; transition:border-color .2s;
            box-sizing:border-box; color:#333;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline:none; border-color:#2179FF; }
        .form-group textarea { resize:vertical; min-height:110px; }
        .contact-submit {
            width:100%; padding:13px; background:linear-gradient(135deg,#1E6DE5,#2179FF);
            color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:700;
            cursor:pointer; transition:opacity .2s; margin-top:6px;
        }
        .contact-submit:hover { opacity:.88; }
        .form-success { display:none; text-align:center; padding:30px 0; }
        .form-success .success-icon { font-size:52px; color:#22c55e; margin-bottom:12px; }
        .form-success h4 { font-size:20px; font-weight:700; margin-bottom:6px; }
        .form-success p  { font-size:14px; color:#666; }
        
        /* ألوان مخصصة للأيقونات */
        .info-icon.office { background: linear-gradient(135deg, #1E6DE5, #2179FF); }
        .info-icon.whatsapp { background: linear-gradient(135deg, #25D366, #128C7E); }
        .info-icon.email { background: linear-gradient(135deg, #EA4335, #C5221F); }
        .info-icon.hours { background: linear-gradient(135deg, #FF9800, #F57C00); }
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
            <a href="index.php" class="logo">
                <img src="./assets/images/logo.png" width="190" height="28" alt="Wealthome">
            </a>
            <nav class="navbar" data-navbar>
                <ul class="navbar-list">
                    <li><a href="index.php"      class="navbar-link label-medium"><?= __('home') ?></a></li>
                    <li><a href="about.php"      class="navbar-link label-medium"><?= __('about') ?></a></li>
                    <li><a href="properties.php" class="navbar-link label-medium"><?= __('properties') ?></a></li>
                    <li><a href="contact.php"    class="navbar-link label-medium active"><?= __('contact') ?></a></li>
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
        <section class="contact-hero">
            <div class="container">
                <h1><?= __('contact_hero_title') ?></h1>
                <p><?= __('contact_hero_desc') ?></p>
            </div>
        </section>

        <section class="contact-section">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h2><?= __('lets_talk') ?></h2>
                        <p><?= __('talk_desc') ?></p>
                        <div class="info-item">
                            <div class="info-icon office"><span class="material-symbols-rounded">location_on</span></div>
                            <div class="info-text">
                                <strong><?= __('our_office') ?></strong>
                                <span>4140 Ilyass Elkhallouki St, Morocco</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon whatsapp"><i class="fab fa-whatsapp"></i></div>
                            <div class="info-text">
                                <strong><?= __('whatsapp_phone') ?></strong>
                                <span><a href="https://wa.me/212689242123" target="_blank" style="color:#2179FF;">+212 689 242 123</a></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon email"><span class="material-symbols-rounded">mail</span></div>
                            <div class="info-text">
                                <strong><?= __('email_us') ?></strong>
                                <span><a href="mailto:hello@wealthome.com" style="color:#2179FF;">hello@wealthome.com</a></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon hours"><span class="material-symbols-rounded">schedule</span></div>
                            <div class="info-text">
                                <strong><?= __('working_hours') ?></strong>
                                <span><?= __('mon_sat') ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="contact-form-card">
                        <div id="contactFormView">
                            <h3><?= __('send_message') ?></h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="ct-name"><?= __('full_name') ?></label>
                                    <input type="text" id="ct-name" placeholder="Your name" required>
                                </div>
                                <div class="form-group">
                                    <label for="ct-email"><?= __('email_address') ?></label>
                                    <input type="email" id="ct-email" placeholder="your@email.com" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="ct-phone"><?= __('phone_number') ?></label>
                                <input type="tel" id="ct-phone" placeholder="+212 6XX XXX XXX">
                            </div>
                            <div class="form-group">
                                <label for="ct-subject"><?= __('subject') ?></label>
                                <select id="ct-subject">
                                    <option value="General Inquiry"><?= __('general_inq') ?></option>
                                    <option value="Buy a Property"><?= __('buy_prop') ?></option>
                                    <option value="Rent a Property"><?= __('rent_prop') ?></option>
                                    <option value="Sell a Property"><?= __('sell_prop') ?></option>
                                    <option value="Other"><?= __('other') ?></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ct-message"><?= __('message') ?></label>
                                <textarea id="ct-message" placeholder="Tell us more about your needs..."></textarea>
                            </div>
                            <button class="contact-submit" onclick="submitContactForm()"><?= __('send_btn') ?></button>
                        </div>
                        <div class="form-success" id="contactSuccess">
                            <div class="success-icon">&#10003;</div>
                            <h4>Message Sent!</h4>
                            <p>Thank you for reaching out. We'll get back to you within 24 hours.</p>
                        </div>
                    </div>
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

    <script>
        async function submitContactForm() {
            const name    = document.getElementById('ct-name').value.trim();
            const email   = document.getElementById('ct-email').value.trim();
            const phone   = document.getElementById('ct-phone').value.trim();
            const subject = document.getElementById('ct-subject').value;
            const message = document.getElementById('ct-message').value.trim();

            if (!name || !email || !message) {
                alert('Please fill in your name, email, and message.'); return;
            }
            try {
                const resp = await fetch('api/inquiries.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, phone, message, subject })
                });
                const data = await resp.json();
                if (data.success) {
                    document.getElementById('contactFormView').style.display = 'none';
                    document.getElementById('contactSuccess').style.display  = 'block';
                } else {
                    alert('Error: ' + data.error);
                }
            } catch(e) {
                alert('Network error. Please try again.');
            }
        }
    </script>
</body>
</html>
