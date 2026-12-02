-- ============================================================
--  Wealthome / projetw — Complete Database (Single File)
--  Run in phpMyAdmin: projetw > SQL tab
--  Or run from CLI: mysql -u root < database.sql
--  Safe to re-run: uses IF NOT EXISTS / MODIFY / ADD IF NOT EXISTS
-- ============================================================

CREATE DATABASE IF NOT EXISTS projetw
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE projetw;

-- -------------------------------------------------------
-- TABLE: proprietaire  (property owners)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `proprietaire` (
    `ID_pro`     INT AUTO_INCREMENT PRIMARY KEY,
    `Nom_P`      VARCHAR(100),
    `Prenom_P`   VARCHAR(100),
    `Tel_P`      VARCHAR(20),
    `whatsaap_P` VARCHAR(20),
    `email`      VARCHAR(150),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- -------------------------------------------------------
-- TABLE: local  (property listings)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `local` (
    `ID_Local`   INT AUTO_INCREMENT PRIMARY KEY,
    `ID_pro`     INT NOT NULL,
    `title`      VARCHAR(200) NOT NULL DEFAULT 'Property',
    `Type`       VARCHAR(100),
    `Prix`       DECIMAL(12,2),
    `Description` TEXT,
    `Photo`      VARCHAR(300) DEFAULT 'property-1.jpg',
    `address`    VARCHAR(300),
    `beds`       TINYINT UNSIGNED DEFAULT 0,
    `baths`      TINYINT UNSIGNED DEFAULT 0,
    `sqft`       INT UNSIGNED DEFAULT 0,
    `badge`      VARCHAR(50) DEFAULT '',
    `number`     TINYINT UNSIGNED,
    `status`     ENUM('available','sold','rented') DEFAULT 'available',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`ID_pro`) REFERENCES `proprietaire`(`ID_pro`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- -------------------------------------------------------
-- TABLE: client  (site visitors / buyers)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `client` (
    `ID_Client`  INT AUTO_INCREMENT PRIMARY KEY,
    `Nom`        VARCHAR(100),
    `Prenom`     VARCHAR(100),
    `Tel`        VARCHAR(20),
    `Whatssap`   VARCHAR(20),
    `email`      VARCHAR(150),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- -------------------------------------------------------
-- TABLE: achat  (purchases / deals)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `achat` (
    `ID_Achat`   INT AUTO_INCREMENT PRIMARY KEY,
    `ID_Client`  INT NOT NULL,
    `DateAchat`  DATETIME DEFAULT CURRENT_TIMESTAMP,
    `notes`      TEXT,
    FOREIGN KEY (`ID_Client`) REFERENCES `client`(`ID_Client`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- TABLE: locaux_achats  (which properties were purchased)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `locaux_achats` (
    `ID_Achat`   INT NOT NULL,
    `ID_Local`   INT NOT NULL,
    `Nbre`       INT DEFAULT 1,
    PRIMARY KEY (`ID_Achat`, `ID_Local`),
    FOREIGN KEY (`ID_Achat`) REFERENCES `achat`(`ID_Achat`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`ID_Local`) REFERENCES `local`(`ID_Local`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- TABLE: admins  (admin panel users)  [NEW]
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(100) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- TABLE: inquiries  (contact & property inquiry forms)  [NEW]
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inquiries` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `property_id`  INT NULL,
    `client_name`  VARCHAR(200) NOT NULL,
    `client_email` VARCHAR(150),
    `client_phone` VARCHAR(20),
    `message`      TEXT,
    `subject`      VARCHAR(200) DEFAULT 'Property Inquiry',
    `status`       ENUM('new','read','replied') DEFAULT 'new',
    `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`property_id`) REFERENCES `local`(`ID_Local`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
--  SEED DATA  (only inserts if tables are empty)
-- ============================================================

-- Default owner
INSERT INTO `proprietaire` (Nom_P, Prenom_P, Tel_P, whatsaap_P, email)
SELECT 'Elkhallouki','Ilyass','+212689242123','+212689242123','ilyass@wealthome.com'
WHERE NOT EXISTS (SELECT 1 FROM `proprietaire` LIMIT 1);

-- 8 default properties
INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'COVA Home Realty','house',710.68,'1901 Thornridge Cir. Shiloh, Hawaii 81063','property-1.jpg',3,2,1430,'New',1
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=1 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'Exit Realty','apartment',630.44,'2972 Westheimer Rd. Santa Ana, Illinois 85486','property-2.jpg',5,4,1630,'',2
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=2 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'The Real Estate Group','villa',475.22,'2118 Thornridge Cir. Syracuse, Connecticut 35624','property-3.jpg',8,5,1240,'',3
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=3 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'757 Realty','bungalow',576.28,'4140 Parker Rd. Allentown, New Mexico 31134','property-4.jpg',6,6,1260,'',4
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=4 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'Beach Pros Realty Inc.','villa',473.85,'2715 Ash Dr. San Jose, South Dakota 83475','property-5.jpg',10,8,2350,'',5
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=5 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'Keller Williams Elite','townhome',105.55,'3517 W. Gray St. Utica, Pennsylvania 57867','property-6.jpg',10,8,1950,'',6
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=6 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'All Pros Real Estate','house',739.65,'8502 Preston Rd. Inglewood, Maine 98380','property-7.jpg',4,4,1580,'',7
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=7 LIMIT 1);

INSERT INTO `local` (ID_pro,title,Type,Prix,address,Photo,beds,baths,sqft,badge,number)
SELECT 1,'FIT Realty','apartment',948.55,'4517 Washington Ave. Manchester, Kentucky 39495','property-8.jpg',3,2,1120,'',8
WHERE NOT EXISTS (SELECT 1 FROM `local` WHERE number=8 LIMIT 1);

-- Default admin user (password = admin123, set via setup.php bcrypt)
INSERT INTO `admins` (username, password)
SELECT 'admin','changeme'
WHERE NOT EXISTS (SELECT 1 FROM `admins` WHERE username='admin' LIMIT 1);

-- NOTE: Run setup.php to properly bcrypt the admin password before logging in.
