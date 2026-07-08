<?php

declare(strict_types=1);

use App\Database\Database;

define('APP_PATH', dirname(__DIR__));

require APP_PATH . '/vendor/autoload.php';

$db = new Database();

$pdo = $db->conn();

$sql = "SELECT * FROM questions";

$stmt = $pdo->query($sql);

$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_URI'] === '/delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $sql = "DELETE FROM questions WHERE (id = $id)";
    $stmt = $pdo->exec($sql);
    header('Location: /');
    exit;
}

if ($_SERVER['REQUEST_URI'] === '/change' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    ob_start();
    require APP_PATH . '/public/views/pages/changeTest.php';
    $content = ob_get_clean();

    ob_start();
    require APP_PATH . '/public/views/layout/mainLayout.php';
    $layout = ob_get_clean();

    echo $layout;

    exit;
}

ob_start();
require APP_PATH . '/public/views/pages/tests.php';
$content = ob_get_clean();

ob_start();
require APP_PATH . '/public/views/layout/mainLayout.php';
$layout = ob_get_clean();

echo $layout;
