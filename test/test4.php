<?php
$host = 'Capaci.synology.me';
$db   = 'Capaci';
$user = 'capaci_admin';
$pass = 'Qrchon.Furina?05';
$port = "3306";
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset;port=$port";

$options = [
    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     echo "✅ Connexion réussie à MariaDB !";
} catch (\PDOException $e) {
     echo "❌ Erreur de connexion : " . $e->getMessage();
}
?>