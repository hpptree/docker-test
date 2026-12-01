<?php
$host = "db";
$dbname = getenv('MYSQL_DATABASE') ?: 'study_db';
$user = getenv('MYSQL_USER') ?: 'devuser';
$pass = getenv('MYSQL_PASSWORD') ?: 'devpass';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo "<h1>Docker 3티어 연동 성공!</h1>";
    echo "<p>Nginx + PHP " . phpversion() . " + MySQL " . $version . "</p>";
} catch (PDOException $e) {
    echo "<h1>DB 연결 실패</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>

<a href="about.php">about</a>
<a href="contact.php">contact</a>