<?php
require_once __DIR__ . '/../includes/db.php';

// Check PDO
if (!isset($pdo) || !($pdo instanceof PDO)) {
    die("❌ Database connection error. Please check your database credentials in db.php");
}

// Helper
function createTable(PDO $pdo, string $table, string $sql)
{
    $stmt = $pdo->prepare("SHOW TABLES LIKE :table");
    $stmt->execute([':table' => $table]);

    if (! $stmt->fetch()) {
        try {
            $pdo->exec($sql);
            echo "✅ Created table: $table <br>";
        } catch (PDOException $e2) {
            echo "❌ Error creating $table: " . $e2->getMessage() . "<br>";
        }
    } else {
        echo "ℹ️ Table already exists: $table <br>";
    }
}

/* ========== Users Table ========== */
createTable($pdo, 'users', "
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fName VARCHAR(255) NOT NULL,
        lName VARCHAR(255) NOT NULL,
        username VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        pass VARCHAR(255) NOT NULL,
        roles VARCHAR(50) NOT NULL,
        status TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=active,0=inactive',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

/* ========== Members Table ========== */
createTable($pdo, 'members', "
    CREATE TABLE members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255) NOT NULL,
        father_name VARCHAR(255) NOT NULL,
        gender VARCHAR(20) NOT NULL,
        village VARCHAR(255) NOT NULL,
        post_office VARCHAR(255) NOT NULL,
        phone_number VARCHAR(50) NULL,
        mfs_type VARCHAR(100) NULL,
        status INT DEFAULT 1,
        created_by INT DEFAULT NULL,
        updated_by INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

/* ========== Groups Table ========== */
createTable($pdo, 'groups', "
    CREATE TABLE groups (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL,
        status INT DEFAULT 1,
        created_by INT DEFAULT NULL,
        updated_by INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

/* ========== Group Members Table ========== */
createTable($pdo, 'group_members', "
    CREATE TABLE group_members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        group_id INT NOT NULL,
        member_id INT NOT NULL,
        role ENUM('PC','APC','Member') NOT NULL,
        position_no TINYINT NOT NULL,
        FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE,
        FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
        UNIQUE (group_id, member_id),
        UNIQUE (group_id, position_no)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

/* ========== Default Users ========== */
$users = [
    ['fName'=>'admin','lName'=>'admin','username'=>'@admin','email'=>'admin@test.com','pass'=>'123','roles'=>'admin'],
    ['fName'=>'admin','lName'=>'','username'=>'user','email'=>'admin@test.com','pass'=>'123456','roles'=>'user']
];

$stmt = $pdo->prepare("INSERT INTO users (fName,lName,username,email,pass,roles) 
                       SELECT :fName,:lName,:username,:email,:pass,:roles 
                       FROM DUAL 
                       WHERE NOT EXISTS (SELECT 1 FROM users WHERE username=:username)");

foreach ($users as $u) {
    $stmt->execute([
        ':fName'=>$u['fName'],
        ':lName'=>$u['lName'],
        ':username'=>$u['username'],
        ':email'=>$u['email'],
        ':pass'=>$u['pass'],
        ':roles'=>$u['roles']
    ]);
}

echo "<br>✅ Migration completed.";
