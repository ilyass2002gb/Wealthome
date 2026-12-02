<?php
/**
 * index.php — الصفحة الرئيسية (يتم تحميل العقارات من قاعدة البيانات)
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
    <title>Wealthome</title>
    <meta name="title" content="Wealthome">
    <meta name="description" content="This is a realestate website devloped by codewithsadee">
    <!-- الأيقونة المفضلة -->
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

    <!-- خطوط جوجل -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- رابط أيقونات جوجل -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0" />

    <!-- خطوط FontAwesome لأيقونة واتساب -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css?v=1.1">

    <!-- نافذة الاستفسار وتنسيقات الشارات -->
    <style>
        /* شارة رقم العقار */
        
        
        .property-number-badge {
            position: absolute;
            top: 5px;
            left: 5px;
            background: linear-gradient(135deg, #1E6DE5, #2179FF);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            z-index: 2;
            box-shadow: 0 2px 8px rgba(33, 121, 255, 0.35); 
            
        }
        

       

        /* زر الاستفسار على البطاقة */
        .inquire-btn {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; margin-top: 16px; padding: 12px;
            background: linear-gradient(135deg, #1E6DE5, #2179FF);
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            transition: all .25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(33, 121, 255, 0.2);
        }
        .story-card .material-symbols-rounded{
            font-variation-settings: 'FILL' 1;
            color: var(--gold) !important;
            transition: var(--transition-duration-quick) var(--transition-easing-quick);
            filter: drop-shadow(0 0 2px rgba(255, 215, 0, 0.3));
        }
        .inquire-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(33, 121, 255, 0.35);
            filter: brightness(1.05);
        }
        .inquire-btn:active { transform: translateY(0); }

        /* طبقة النافذة المنبثقة */
        .inquiry-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }
        .inquiry-overlay.active { display: flex; }

        .inquiry-modal {
            background: #fff;
            border-radius: 16px;
            padding: 36px 32px 28px;
            max-width: 480px;
            width: 94%;
            position: relative;
            box-shadow: 0 20px 60px rgba(0,0,0,0.22);
            animation: slideUp 0.3s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(40px); opacity: 0; }
            to   { transform: translateY(0);   opacity: 1; }
        }
        .inquiry-modal h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
            background: linear-gradient(135deg, #1E6DE5, #2179FF);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .inquiry-modal .modal-subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 20px;
        }
        .inquiry-modal label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 4px;
        }
        .inquiry-modal input,
        .inquiry-modal textarea {
            width: 100%;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 14px;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        .inquiry-modal input:focus,
        .inquiry-modal textarea:focus {
            outline: none;
            border-color: #2179FF;
        }
        .inquiry-modal textarea { resize: vertical; min-height: 80px; }
        .modal-submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1E6DE5, #2179FF);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .modal-submit-btn:hover { opacity: 0.88; }
        .modal-close {
            position: absolute;
            top: 14px;
            right: 18px;
            font-size: 22px;
            background: none;
            border: none;
            cursor: pointer;
            color: #aaa;
            line-height: 1;
        }
        .modal-close:hover { color: #333; }
        .modal-success {
            display: none;
            text-align: center;
            padding: 20px 0;
        }
        .modal-success .success-icon {
            font-size: 48px;
            color: #22c55e;
            margin-bottom: 12px;
        }
        .modal-success h3 { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
        .modal-success p  { font-size: 14px; color: #666; }

        /* محاذاة ارتفاع العنوان */
        .card-tex { 
            display: -webkit-box; -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical; overflow: hidden;
            min-height: 48px; /* مضافة لتلاؤم ارتفاع السطر مع خط Montserrat */
        }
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

    <!--JS link-->
    <script defer src="./assets/js/script.js"></script>
    <!---  Preload Images --->
</head>

<body>
    <!-- رأس الصفحة -->
    <header class="header active " data-header>
        <div class="container">
            <a href="#" class="logo">
                <img src="./assets/images/logo.png" width="190" height="28" alt="Wealthome">
            </a>
            <nav class="navbar " data-navbar>
                <ul class="navbar-list">
                    <li>
                        <a href="index.php" class="navbar-link label-medium active"><?= __('home') ?></a>
                    </li>

                    <li>
                        <a href="about.php" class="navbar-link label-medium"><?= __('about') ?></a>
                    </li>

                    <li>
                        <a href="properties.php" class="navbar-link label-medium"><?= __('properties') ?></a>
                    </li>

                    <li>
                        <a href="contact.php" class="navbar-link label-medium"><?= __('contact') ?></a>
                    </li>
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
            <button class="nav-toggle-btn icon-btn  " aria-label="toggle navbar" data-nav-toggler>
                <span class="material-symbols-rounded open" aria-hidden="true">menu</span>

                <span class="material-symbols-rounded close" aria-hidden="true">close</span>



            </button>
        </div>
    </header>

    <main>
        <article>
            <!-- القسم الرئيسي -->
            <section class="hero ">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="headline-large hero-title"><?= __('hero_title') ?></h1>
                        <p class="body-large hero-text"><?= __('hero_desc') ?>

                        </p>
                        <form action="./" method="get" class="search-bar">
                            <label class="search-item">
                                <span class="label-medium label"><?= __('want_to') ?></span>

                                <select name="want-to" class="search-item-field body-medium">
                                    <option value="sell" selected><?= __('sell') ?></option>

                                </select>
                                <span class="material-symbols-rounded" aria-hidden="true">real_estate_agent</span>

                            </label>

                            <label class="search-item">
                                <span class="label-medium label"><?= __('property_type') ?></span>

                                <select name="property-type" class="search-item-field body-medium">
                                    <option value="any" selected><?= __('any') ?></option>
                                    <option value="apartment" selected><?= __('apartment') ?></option>
                                    <option value="bungalow" selected><?= __('bungalow') ?></option>
                                    <option value="villa" selected><?= __('villa') ?></option>
                                    <option value="Townhome" selected><?= __('townhome') ?></option>
                                    <option value="house" selected><?= __('house') ?></option>
                                    <option value="loft" selected><?= __('loft') ?></option>
                                </select>
                                <span class="material-symbols-rounded" aria-hidden="true">gite</span>
                            </label>

                            <label class="search-item">
                                <span class="label-medium label"><?= __('location') ?></span>
                                <input type="text" name="location" class="search-item-field body-medium"
                                    placeholder="<?= __('location') ?>">
                                <span class="material-symbols-rounded" aria-hidden="true">location_on</span>

                            </label>
                            <button type="submit" class="search-btn">
                                <span class="material-symbols-rounded" aria-hidden="true">search</span>
                                <span class="label-medium"><?= __('search') ?></span>
                            </button>
                        </form>


                    </div>

                    <img src="./assets/images/hero.png" width="816" height="659" role="presentation"
                        class="hero-banner">
                    <img src="./assets/images/bg-pattern.png" width="1240" height="840" role="presentation"
                        class="bg-pattern">
                </div>
            </section>

            <!-- قسم العقارات -->
            <section class="section property" aria-labelledby="property-Label">
                <div class="container">

                    <div class="title-wrapper">
                        <div>
                            <h2 class="section-title headline-small"><?= __('best_home_title') ?></h2>

                            <p class="section-text body-large"><?= __('best_home_desc') ?>

                            </p>

                        </div>
                        <a href="#" class="btn btn-outline"><?= __('explore_more') ?></a>
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_outward</span>



                    </div>

                    <div class="property-list">
                        <?php foreach ($properties as $prop): ?>
                        <?php
                            $photo    = $prop['Photo'] ?? 'property-1.jpg';
                            $photoSrc = './assets/images/' . htmlspecialchars($photo);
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
                        <div class="card">
                            <div class="card-banner">
                                <figure class="img-holder" style="--width: 585; --height:390">
                                    <img src="<?= $photoSrc ?>" width="585" height="390" alt="<?= $title ?>" class="img-cover" onerror="this.src='./assets/images/property-1.jpg'">
                                </figure>
                                <?php if ($num): ?><span class="property-number-badge">#<?= $num ?></span><?php endif; ?>
                                <?php if ($badge): ?><span class="badge label-medium"><?= $badge ?></span><?php endif; ?>

                                <a href="https://wa.me/212689242123?text=Hello, I'm interested in the property: <?= urlencode($title) ?>" 
                                   class="icon-btn whatsapp-btn" 
                                   aria-label="Contact on WhatsApp" 
                                   target="_blank">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            </div>
                            <div class="card-content">
                                <span class="title-large">$<?= $price ?></span>
                                <h3>
                                    <a href="#" class="title-small card-title"><?= $title ?></a>
                                </h3>
                                <address class="body-medium card-tex">
                                    <?= $addr ?>
                                </address>

                                <div class="card-meta-list">
                                    <div class="meta-item">
                                        <span class="material-symbols-rounded meta-icon" aria-hidden="true">bed</span>
                                        <span class="meta-text label-medium"><?= $beds ?> <?= __('bed') ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="material-symbols-rounded meta-icon" aria-hidden="true">bathtub</span>
                                        <span class="meta-text label-medium"><?= $baths ?> <?= __('bath') ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="material-symbols-rounded meta-icon" aria-hidden="true">straighten</span>
                                        <span class="meta-text label-medium"><?= $sqft ?> <?= __('sqft') ?></span>
                                    </div>
                                </div>
                                <button class="inquire-btn"
                                        onclick="openInquiry(<?= $id ?>, <?= $num ?: 0 ?>, '<?= addslashes($title) ?>')">
                                    <span class="material-symbols-rounded" style="font-size: 18px;">mail</span>
                                    I'm Interested
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
</div>

                </div>
            </section>


            <!-- المميزات -->
            <section class="section feature" aria-label="feature-label">
                <div class="container">

                    <figure class="feature-banner">
                        <img src="./assets/images/feature-banner-1.jpg" width="1020" height="690" loading="lazy"
                            alt="feature banner" class="img-cover">
                    </figure>

                    <div class="feature-content">
                        <h2 class="headline-medium" id="feature-label"><?= __('feature_special_1') ?></h2>
                        <p class="body-large feature-text"><?= __('feature_text') ?>

                        </p>

                        <ul class="feature-list">

                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('smart_home') ?></span>

                            </li>
                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('beautiful_scene') ?></span>

                            </li>
                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('exceptional_lifestyle') ?></span>

                            </li>
                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('complete_security') ?></span>

                            </li>
                        </ul>


                    </div>


                </div>
            </section>


            <section class="section feature feature-2" aria-label="feature-label-2">
                <div class="container">

                    <figure class="feature-banner">
                        <img src="./assets/images/feature-banner-2.jpg" width="1020" height="690" loading="lazy"
                            alt="feature banner" class="img-cover">
                    </figure>

                    <div class="feature-content">
                        <h2 class="headline-medium" id="feature-label-2"><?= __('feature_special_2') ?>

                        </h2>
                        <p class="body-large feature-text"><?= __('feature_text') ?>

                        </p>

                        <ul class="feature-list">

                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('smart_home') ?></span>

                            </li>
                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('beautiful_scene') ?></span>

                            </li>
                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('exceptional_lifestyle') ?></span>

                            </li>
                            <li class="feature-item">
                                <span class="material-symbols-rounded feature-icon" aria-hidden="true">check_circle

                                </span>
                                <span class="body-medium"><?= __('complete_security') ?></span>

                            </li>
                        </ul>


                    </div>


                </div>
            </section>

            <!-- الفيديو -->
            <section class="section video">
                <div class="container">

                    <div class="video-card" style="background: none; height: auto; display: block;">
                        <video src="./video.mp4" controls autoplay muted loop style="width: 100%; border-radius: 32px; box-shadow: var(--shadow-2); aspect-ratio: 16/9; object-fit: cover;" poster="./assets/images/video-card.jpg">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>

            </section>

            <!-- القصص والتجارب -->
            <section class="section story">
                <div class="container">
                    <div class="title-wrapper">
                        <div>
                            <p class="section-subtitle title-medium"><?= __('our_customers') ?></p>
                            <h2 class="section-title headline-medium"><?= __('help_families') ?></h2>

                            <ul class="avatar-list">

                                <li class="avatar">
                                    <img src="./assets/images/avatar-1.jpg" alt="120" height="80" loading="lazy"
                                        alt="John smith" class="img-cover">
                                </li>

                                <li class="avatar">
                                    <img src="./assets/images/avatar-2.jpg" alt="120" height="80" loading="lazy"
                                        alt="Jane smith" class="img-cover">
                                </li>

                                <li class="avatar">
                                    <img src="./assets/images/avatar-3.jpg" alt="120" height="80" loading="lazy"
                                        alt="John smith" class="img-cover">
                                </li>

                                <li class="avatar">
                                    <img src="./assets/images/avatar-4.jpg" alt="120" height="80" loading="lazy"
                                        alt="Jane smith" class="img-cover">

                                    <div class="overlay-content">
                                        <span class="label-medium">99+</span>
                                    </div>

                                </li>


                            </ul>
                        </div>

                        <a href="#" class="btn btn-outline">
                            <span class="label-medium"><?= __('view_all_stories') ?></span>
                            <span class="material-symbols-rounded" aria-hidden="true">arrow_outward</span>
                        </a>

                    </div>

                    <ul class="story-list">
                        <li class="story-card" style="background-image: url('./assets/images/story-1.jpg')">
                            <a href="#" class="overlay-content">

                                <div>
                                    <h3 class="title-small">Chris Traeger</h3>

                                    <div class="rating-wrapper">
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>

                                        <data class="title-small rating-text" value="5">5.0</data>

                                    </div>
                                </div>

                                <figure class="card-avatar">
                                    <img src="./assets/images/story-avatar-1.jpg" width="56" height="56" loading="lazy"
                                        alt="Chris Traeger" class="img-cover">
                                </figure>


                            </a>


                        </li>

                        <li class="story-card" style="background-image: url('./assets/images/story-2.jpg')">
                            <a href="#" class="overlay-content">

                                <div>
                                    <h3 class="title-small">Duke Silver</h3>

                                    <div class="rating-wrapper">
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>

                                        <data class="title-small rating-text" value="5">5.0</data>

                                    </div>
                                </div>

                                <figure class="card-avatar">
                                    <img src="./assets/images/story-avatar-2.jpg" width="56" height="56" loading="lazy"
                                        alt="Duke Silver" class="img-cover">
                                </figure>


                            </a>


                        </li>

                        <li class="story-card" style="background-image: url('./assets/images/story-3.jpg')">
                            <a href="#" class="overlay-content">

                                <div>
                                    <h3 class="title-small">Tsukasa Aoi</h3>

                                    <div class="rating-wrapper">
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>

                                        <data class="title-small rating-text" value="5">5.0</data>

                                    </div>
                                </div>

                                <figure class="card-avatar">
                                    <img src="./assets/images/story-avatar-3.jpg" width="56" height="56" loading="lazy"
                                        alt="Tsukasa Aoi" class="img-cover">
                                </figure>


                            </a>


                        </li>

                        <li class="story-card" style="background-image: url('./assets/images/story-4.jpg')">
                            <a href="#" class="overlay-content">

                                <div>
                                    <h3 class="title-small">Freida Varnes</h3>

                                    <div class="rating-wrapper">
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>

                                        <data class="title-small rating-text" value="5">5.0</data>

                                    </div>
                                </div>

                                <figure class="card-avatar">
                                    <img src="./assets/images/story-avatar-4.jpg" width="56" height="56" loading="lazy"
                                        alt="Freida Varnes " class="img-cover">
                                </figure>


                            </a>


                        </li>

                        <li class="story-card" style="background-image: url('./assets/images/story-5.jpg')">
                            <a href="#" class="overlay-content">

                                <div>
                                    <h3 class="title-small">Carl Lorthner</h3>

                                    <div class="rating-wrapper">
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>

                                        <data class="title-small rating-text" value="5">5.0</data>

                                    </div>
                                </div>

                                <figure class="card-avatar">
                                    <img src="./assets/images/story-avatar-5.jpg" width="56" height="56" loading="lazy"
                                        alt="Carl Lorthner " class="img-cover">
                                </figure>


                            </a>


                        </li>

                        <li class="story-card" style="background-image: url('./assets/images/story-6.jpg')">
                            <a href="#" class="overlay-content">

                                <div>
                                    <h3 class="title-small">Marci Senter</h3>

                                    <div class="rating-wrapper">
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>
                                        <span class="material-symbols-rounded" aria-hidden="true" style="color: #FFD700 !important;">star</span>

                                        <data class="title-small rating-text" value="5">5.0</data>

                                    </div>
                                </div>

                                <figure class="card-avatar">
                                    <img src="./assets/images/story-avatar-6.jpg" width="56" height="56" loading="lazy"
                                        alt="Carl Lorthner" class="img-cover">
                                </figure>


                            </a>


                        </li>

                    </ul>



                </div>
            </section>


        </article>

    </main>


    <!-- تذييل الصفحة -->
    <footer class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-brand">
                    <a href="#" class="logo">
                        <img src="./assets/images/logo.png" width="190" height="28" alt="wealthome">

                    </a>
                    <p class="body-medium footer-text">
                        Lorem ipsum dolor sit amet consectetur. Non bibendum sit non congue pharetra pulvinar leo. Sed
                        ut amet ipsum.
                    </p>

                </div>

                <nav class="footer-nav" aria-labelledby="nav-label-1">
                    <p class="title-small footer-list-title" id="nav-label-1"><?= __('quick_links') ?></p>

                    <ul class="footer-list">
                        <li><a href="index.php" class="body-medium footer-link"><?= __('home') ?></a></li>
                        <li><a href="about.php" class="body-medium footer-link"><?= __('about') ?></a></li>
                        <li><a href="properties.php" class="body-medium footer-link"><?= __('properties') ?></a></li>
                        <li><a href="contact.php" class="body-medium footer-link"><?= __('contact') ?></a></li>
                        
                    </ul>

                </nav>

                <nav class="footer-nav" aria-labelledby="nav-label-2">
                    <p class="title-small footer-list-title" id="nav-label-2"><?= __('support') ?></p>

                    <ul class="footer-list">
                        <li>
                            <a href="about.php" class="body-medium footer-link"><?= __('about_us') ?></a>
                        </li>
                        <li>
                            <a href="login.php" class="body-medium footer-link" style="display: flex; align-items: center; gap: 6px;">
                                <span class="material-symbols-rounded" style="font-size: 18px;">key</span> <?= __('login') ?>
                            </a>
                        </li>
                        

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
                        </li>
                    </ul>

                </nav>

            </div>


        </div>
        <div class="footer-bottom">
            <div class="container">
                <p class="copyright body-medium "><?= __('copyright') ?></p>
            </div>

    </footer>




    <!-- ===== نافذة الاستفسار المنبثقة ===== -->
    <div class="inquiry-overlay" id="inquiryOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="inquiry-modal">
            <button class="modal-close" onclick="closeInquiry()" aria-label="Close">&times;</button>

            <!-- Form view -->
            <div id="modalFormView">
                <h2 id="modalTitle">Property Inquiry</h2>
                <p class="modal-subtitle" id="modalSubtitle">Fill in your details and we'll get back to you shortly.</p>

                <label for="inq-name">Full Name *</label>
                <input type="text" id="inq-name" placeholder="Your full name" required>

                <label for="inq-email">Email Address *</label>
                <input type="email" id="inq-email" placeholder="your@email.com" required>

                <label for="inq-phone">Phone Number</label>
                <input type="tel" id="inq-phone" placeholder="+212 6XX XXX XXX">

                <label for="inq-message">Message</label>
                <textarea id="inq-message" placeholder="Tell us more about what you're looking for..."></textarea>

                <button class="modal-submit-btn" onclick="submitInquiry()">Send Inquiry &rarr;</button>
            </div>

            <!-- Success view -->
            <div class="modal-success" id="modalSuccessView">
                <div class="success-icon">&#10003;</div>
                <h3>Message Envoyé !</h3>
                <p>Merci ! Nous avons reçu votre demande pour <strong id="successPropName"></strong>. Nous vous contacterons bientôt.</p>
                <button class="modal-submit-btn" style="margin-top:18px;" onclick="closeInquiry()">Fermer</button>
            </div>
        </div>
    </div>

    <script>
        // ---- نافذة الاستفسار المنبثقة ----
        let currentPropId = null;
        let currentPropNumber = null;
        let currentPropName   = null;

        function openInquiry(id, number, name) {
            currentPropId     = id;
            currentPropNumber = number;
            currentPropName   = name;
            document.getElementById('modalTitle').textContent    = 'Property #' + number + ' – Inquiry';
            document.getElementById('modalSubtitle').textContent = 'Interested in "' + name + '"? Fill in your details.';
            document.getElementById('modalFormView').style.display    = 'block';
            document.getElementById('modalSuccessView').style.display = 'none';
            // مسح الحقول
            ['inq-name','inq-email','inq-phone','inq-message'].forEach(id => document.getElementById(id).value = '');
            document.getElementById('inquiryOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeInquiry() {
            document.getElementById('inquiryOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        // إغلاق النافذة عند النقر خارجها
        document.getElementById('inquiryOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeInquiry();
        });

        async function submitInquiry() {
            const name    = document.getElementById('inq-name').value.trim();
            const email   = document.getElementById('inq-email').value.trim();
            const phone   = document.getElementById('inq-phone').value.trim();
            const message = document.getElementById('inq-message').value.trim();

            if (!name || !email) {
                alert('Please fill in your name and email.');
                return;
            }

            try {
                // التأكد من تعيين رقم العقار الحالي بشكل صحيح
                // openInquiry تستقبل أيضاً المعرّف، سنحدث التوقيع
                // قد لا يوجد currentPropId في HTML الجديد إلا إذا أضفناه يدوياً
                const resp = await fetch('api/inquiries.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        name, email, phone, message,
                        property_id: currentPropId, // ملاحظة: يجب تعريفه في JS
                        subject: 'Inquiry for ' + currentPropName
                    })
                });
                const data = await resp.json();
                if (data.success) {
                    document.getElementById('modalFormView').style.display    = 'none';
                    document.getElementById('modalSuccessView').style.display = 'block';
                    document.getElementById('successPropName').textContent = currentPropName;
                } else {
                    alert('Error: ' + data.error);
                }
            } catch(e) {
                alert('Network error. Please try again.');
            }
        }

        // إغلاق النافذة بمفتاح Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeInquiry();
        });
    </script>

</body>

</html>