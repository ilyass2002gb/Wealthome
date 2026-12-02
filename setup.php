<?php
/**
 * setup.php — إعداد لمرة واحدة لقاعدة البيانات 'projetw'
 * تفضل بزيارة: http://localhost/ilyass-kh/setup.php
 * ثم احذف هذا الملف بعد الانتهاء من الإعداد.
 */

require_once __DIR__ . '/config/db.php';

$messages = [];
$errors   = [];

// اختبار الاتصال بقاعدة البيانات
try {
    $pdo = db();
    $messages[] = '✅ Connected to database: <strong>projetw</strong>';
} catch (Exception $e) {
    $errors[] = '❌ DB Connection failed: ' . $e->getMessage();
}

if (empty($errors)) {
    // تشغيل كل جملة ALTER بشكل منفصل (نهج آمن)
    $alterStatements = [
        // إصلاح أنواع أعمدة جدول local
        "ALTER TABLE `local` MODIFY COLUMN `Description` TEXT NULL",
        "ALTER TABLE `local` MODIFY COLUMN `Prix` DECIMAL(12,2) NULL",
        // إضافة الأعمدة المفقودة إلى جدول local
        "ALTER TABLE `local` ADD COLUMN `title`      VARCHAR(200) NOT NULL DEFAULT 'Property'",
        "ALTER TABLE `local` ADD COLUMN `address`    VARCHAR(300) NULL",
        "ALTER TABLE `local` ADD COLUMN `beds`       TINYINT UNSIGNED DEFAULT 0",
        "ALTER TABLE `local` ADD COLUMN `baths`      TINYINT UNSIGNED DEFAULT 0",
        "ALTER TABLE `local` ADD COLUMN `sqft`       INT UNSIGNED DEFAULT 0",
        "ALTER TABLE `local` ADD COLUMN `badge`      VARCHAR(50) DEFAULT ''",
        "ALTER TABLE `local` ADD COLUMN `number`     TINYINT UNSIGNED NULL",
        "ALTER TABLE `local` ADD COLUMN `status`     ENUM('available','sold','rented') DEFAULT 'available'",
        "ALTER TABLE `local` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP",
        // إصلاح جدول client
        "ALTER TABLE `client` MODIFY COLUMN `Tel` VARCHAR(20) NULL",
        "ALTER TABLE `client` ADD COLUMN `email`      VARCHAR(150) NULL",
        "ALTER TABLE `client` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP",
        // إصلاح جدول proprietaire
        "ALTER TABLE `proprietaire` MODIFY COLUMN `Tel_P` VARCHAR(20) NULL",
        "ALTER TABLE `proprietaire` ADD COLUMN `email`      VARCHAR(150) NULL",
        "ALTER TABLE `proprietaire` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP",
    ];

    foreach ($alterStatements as $sql) {
        try {
            $pdo->exec($sql);
        } catch (Exception $e) {
            // قد يكون العمود موجوداً مسبقاً — ليس خطأ فادحاً
        }
    }
    $messages[] = '✅ <code>local</code>, <code>client</code>, <code>proprietaire</code> tables updated.';

    // إنشاء جدول المسؤولين
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `admins` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `username`   VARCHAR(100) NOT NULL UNIQUE,
            `password`   VARCHAR(255) NOT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $messages[] = '✅ <code>admins</code> table ready.';
    } catch (Exception $e) {
        $errors[] = '❌ admins table: ' . $e->getMessage();
    }

    // إنشاء جدول الاستفسارات
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `inquiries` (
            `id`           INT AUTO_INCREMENT PRIMARY KEY,
            `property_id`  INT NULL,
            `client_name`  VARCHAR(200) NOT NULL,
            `client_email` VARCHAR(150) NULL,
            `client_phone` VARCHAR(20)  NULL,
            `message`      TEXT         NULL,
            `subject`      VARCHAR(200) DEFAULT 'Property Inquiry',
            `status`       ENUM('new','read','replied') DEFAULT 'new',
            `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`property_id`) REFERENCES `local`(`ID_Local`) ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $messages[] = '✅ <code>inquiries</code> table ready.';
    } catch (Exception $e) {
        $errors[] = '❌ inquiries table: ' . $e->getMessage();
    }

    // إنشاء أو تحديث حساب المسؤول مع تشفير bcrypt صحيح
    try {
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE username='admin'");
        $stmt->execute();
        if ($stmt->fetch()) {
            $pdo->prepare("UPDATE admins SET password=? WHERE username='admin'")->execute([$hash]);
            $messages[] = '✅ Admin password re-hashed (admin / admin123).';
        } else {
            $pdo->prepare("INSERT INTO admins (username,password) VALUES ('admin',?)")->execute([$hash]);
            $messages[] = '✅ Admin user created (admin / admin123).';
        }
    } catch (Exception $e) {
        $errors[] = '❌ Admin user: ' . $e->getMessage();
    }

    // إضافة بيانات أولية لجدول proprietaire إذا كان فارغاً
    $propCount = $pdo->query("SELECT COUNT(*) FROM `proprietaire`")->fetchColumn();
    if ($propCount == 0) {
        $pdo->exec("INSERT INTO `proprietaire` (Nom_P,Prenom_P,Tel_P,whatsaap_P,email) VALUES ('Elkhallouki','Ilyass','+212689242123','+212689242123','ilyass@wealthome.com')");
        $messages[] = '✅ Default proprietaire added.';
    }

    // إضافة بيانات أولية للعقارات إذا كان الجدول فارغاً
    $localCount = (int)$pdo->query("SELECT COUNT(*) FROM `local`")->fetchColumn();
    if ($localCount === 0) {
        $ownerId = $pdo->query("SELECT ID_pro FROM `proprietaire` LIMIT 1")->fetchColumn();
        $seeds = [
            [1,'COVA Home Realty','house',710.68,'1901 Thornridge Cir. Shiloh, Hawaii 81063','property-1.jpg',3,2,1430,'New'],
            [2,'Exit Realty','apartment',630.44,'2972 Westheimer Rd. Santa Ana, Illinois 85486','property-2.jpg',5,4,1630,''],
            [3,'The Real Estate Group','villa',475.22,'2118 Thornridge Cir. Syracuse, Connecticut 35624','property-3.jpg',8,5,1240,''],
            [4,'757 Realty','bungalow',576.28,'4140 Parker Rd. Allentown, New Mexico 31134','property-4.jpg',6,6,1260,''],
            [5,'Beach Pros Realty Inc.','villa',473.85,'2715 Ash Dr. San Jose, South Dakota 83475','property-5.jpg',10,8,2350,''],
            [6,'Keller Williams Elite','townhome',105.55,'3517 W. Gray St. Utica, Pennsylvania 57867','property-6.jpg',10,8,1950,''],
            [7,'All Pros Real Estate','house',739.65,'8502 Preston Rd. Inglewood, Maine 98380','property-7.jpg',4,4,1580,''],
            [8,'FIT Realty','apartment',948.55,'4517 Washington Ave. Manchester, Kentucky 39495','property-8.jpg',3,2,1120,''],
        ];
        $ins = $pdo->prepare("INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        foreach ($seeds as $s) {
            // $s هو [رقم، عنوان، نوع، سعر، عنوان، صورة، غرف، حمامات، مساحة، شارة]
            // نحتاج إلى [ID_pro, عنوان, نوع, سعر, عنوان, صورة, غرف, حمامات, مساحة, شارة, رقم]
            $data = [
                $ownerId,   // معرّف المالك
                $s[1],     // العنوان
                $s[2],     // النوع
                $s[3],     // السعر
                $s[4],     // العنوان
                $s[5],     // الصورة
                $s[6],     // الغرف
                $s[7],     // الحمامات
                $s[8],     // المساحة
                $s[9],     // الشارة
                $s[0]      // الرقم
            ];
            $ins->execute($data);
        }
        $messages[] = '✅ 8 properties seeded into <code>local</code> table.';
    } else {
        $messages[] = "✅ <code>local</code> table already has $localCount rows — skipped seeding.";
    }

    // التحقق من صحة تسجيل الدخول
    $row = $pdo->prepare("SELECT password FROM admins WHERE username='admin'");
    $row->execute();
    $r = $row->fetch();
    if ($r && password_verify('admin123', $r['password'])) {
        $messages[] = '✅ Login test passed — <strong>admin / admin123</strong> verified.';
    } else {
        $errors[] = '❌ Login test failed.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wealthome Setup</title>
    <style>
        body { font-family:'Segoe UI',sans-serif; max-width:700px; margin:50px auto; padding:0 20px; }
        h1   { font-size:26px; margin-bottom:6px; }
        .msg { background:#d1fae5; border-left:4px solid #22c55e; padding:10px 16px; margin:7px 0; border-radius:6px; font-size:14px; }
        .err { background:#fee2e2; border-left:4px solid #dc2626; padding:10px 16px; margin:7px 0; border-radius:6px; font-size:14px; }
        .links { margin-top:24px; display:flex; gap:10px; flex-wrap:wrap; }
        .link-btn { display:inline-block; padding:10px 20px; background:#7b2ff7; color:#fff; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px; }
        .warn { background:#fef3c7; border-left:4px solid #f59e0b; padding:12px 16px; margin-top:20px; border-radius:6px; font-size:13px; }
    </style>
</head>
<body>
    <h1>🏠 Wealthome — Database Setup</h1>
    <p style="color:#666;margin-bottom:16px;">Connecting to: <code>localhost / projetw</code></p>

    <?php foreach ($messages as $m): ?>
        <div class="msg"><?= $m ?></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $e): ?>
        <div class="err"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <?php if (empty($errors)): ?>
    <div class="links">
        <a href="/ilyass-kh/index.php"          class="link-btn">🏠 Homepage</a>
        <a href="/ilyass-kh/login.php"           class="link-btn">🔑 Login</a>
        <a href="/ilyass-kh/admin_dashboard.php" class="link-btn">📋 Dashboard</a>
        <a href="/ilyass-kh/properties.php"      class="link-btn">🏘 Properties</a>
    </div>
    <div class="warn">⚠️ <strong>Delete <code>setup.php</code></strong> from your server after setup is complete!</div>
    <?php endif; ?>
</body>
</html>
