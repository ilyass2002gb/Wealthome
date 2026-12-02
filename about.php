<?php
/**
 * about.php — صفحة من نحن
 */
require_once __DIR__ . '/config/lang.php';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Wealthome</title>
    <meta name="description" content="Learn more about Wealthome – your trusted real estate partner since 2020.">
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <script defer src="./assets/js/script.js"></script>
    <style>
        
        .about-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 120px 0 80px; text-align: center; color: #fff;
        }
        .about-hero h1 { font-size: clamp(32px, 6vw, 56px); font-weight: 700; margin-bottom: 20px; letter-spacing: -1px; }
        .about-hero p { font-size: 18px; color: rgba(255,255,255,0.8); max-width: 650px; margin: 0 auto; line-height: 1.6; }

        .about-content { padding: 100px 0; }
        .about-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 60px; align-items: center; }
        @media (max-width: 992px) { .about-grid { grid-template-columns: 1fr; } }

        .about-image { position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.15); }
        .about-image img { width: 100%; height: 500px; display: block; }
        .about-experience {
            position: absolute; bottom: 30px; right: 30px;
            background: linear-gradient(135deg, #1E6DE5, #2179FF);
            color: #fff; padding: 25px 30px; border-radius: 15px;
            text-align: center; box-shadow: 0 10px 30px rgba(33, 121, 255, 0.3);
        }
        .about-experience span { display: block; font-size: 36px; font-weight: 700; line-height: 1; }
        .about-experience p { font-size: 14px; font-weight: 600; text-transform: uppercase; margin-top: 5px; }

        .about-text h2 { font-size: 32px; font-weight: 700; color: #1a1a2e; margin-bottom: 25px; }
        .about-text p { font-size: 16px; color: #555; line-height: 1.8; margin-bottom: 25px; }
        
        .feature-list { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .feature-item { display: flex; align-items: center; gap: 12px; }
        .feature-icon {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(33, 121, 255, 0.1); color: #2179FF;
            display: flex; align-items: center; justify-content: center;
        }
        .feature-item span { font-size: 14px; font-weight: 600; color: #1a1a2e; }

        .stats-section { background: #f8faff; padding: 80px 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; text-align: center; }
        @media (max-width: 768px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        .stat-card h3 { font-size: 42px; font-weight: 700; color: #2179FF; margin-bottom: 10px; }
        .stat-card p { font-size: 15px; font-weight: 600; color: #666; text-transform: uppercase; letter-spacing: 1px; }

        .team-section { padding: 100px 0; text-align: center; }
        .team-section h2 { font-size: 32px; font-weight: 700; margin-bottom: 50px; }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .team-card { background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; }
        .team-card:hover { transform: translateY(-10px); }
        .team-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px; border: 4px solid #f0f0f0; }
        .team-card h4 { font-size: 20px; font-weight: 700; margin-bottom: 5px; }
        .team-card p { color: #2179FF; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .social-links { display: flex; justify-content: center; gap: 15px; }
        .social-links a { color: #888; transition: 0.2s; font-size: 18px; }
        .social-links a:hover { color: #2179FF; }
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
                    <li><a href="about.php"      class="navbar-link label-medium active"><?= __('about') ?></a></li>
                    <li><a href="properties.php" class="navbar-link label-medium"><?= __('properties') ?></a></li>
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
        <section class="about-hero">
            <div class="container">
                <h1><?= __('about_hero_title') ?></h1>
                <p><?= __('about_hero_desc') ?></p>
            </div>
        </section>

        <section class="about-content">
            <div class="container">
                <div class="about-grid">
                    <div class="about-image">
                        <img src="./assets/images/about.jpg" alt="Our Team Work">
                        <div class="about-experience">
                            <span>15+</span>
                            <p><?= __('years_exp') ?></p>
                        </div>
                    </div>
                    <div class="about-text">
                        <h2><?= __('about_title') ?></h2>
                        <p><?= __('about_p1') ?></p>
                        <p><?= __('about_p2') ?></p>
                        
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon"><span class="material-symbols-rounded">verified</span></div>
                                <span><?= __('verified_props') ?></span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><span class="material-symbols-rounded">support_agent</span></div>
                                <span><?= __('247_support') ?></span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><span class="material-symbols-rounded">payments</span></div>
                                <span><?= __('transparent_pricing') ?></span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><span class="material-symbols-rounded">location_on</span></div>
                                <span><?= __('prime_locations') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats-section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>1.2k+</h3>
                        <p><?= __('props_sold') ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>450+</h3>
                        <p><?= __('happy_clients') ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>80+</h3>
                        <p><?= __('awards_won') ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>15+</h3>
                        <p><?= __('cities_covered') ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="team-section">
            <div class="container">
                <h2><?= __('meet_experts') ?></h2>
                <div class="team-grid">
                    <div class="team-card">
                        <img src="./assets/images/avatar-1.jpg" alt="Expert" class="team-img" onerror="this.src='./assets/images/property-1.jpg'">
                        <h4>Reda Alami</h4>
                        <p>Founder & CEO</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-card">
                        <img src="./assets/images/avatar-2.jpg" alt="Expert" class="team-img" onerror="this.src='./assets/images/property-1.jpg'">
                        <h4>Sara Mansouri</h4>
                        <p>Lead Agent</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-card">
                        <img src="./assets/images/avatar-3.jpg" alt="Expert" class="team-img" onerror="this.src='./assets/images/property-1.jpg'">
                        <h4>Mehdi Alaoui</h4>
                        <p>Property Manager</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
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
                <nav class="footer-nav">
                    <p class="title-small footer-list-title"><?= __('quick_links') ?></p>
                    <ul class="footer-list">
                        <li><a href="index.php"      class="body-medium footer-link"><?= __('home') ?></a></li>
                        <li><a href="about.php"      class="body-medium footer-link"><?= __('about') ?></a></li>
                        <li><a href="properties.php" class="body-medium footer-link"><?= __('properties') ?></a></li>
                        <li><a href="contact.php"    class="body-medium footer-link"><?= __('contact') ?></a></li>
                        <li><a href="login.php"      class="body-medium footer-link"><?= __('login') ?></a></li>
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

</body>
</html>
