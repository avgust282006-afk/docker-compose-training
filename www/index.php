<?php
$sources = [
    'MySQL' => ['mysql:host=db;dbname=myDb;charset=utf8mb4', 'user', 'MYSQL_PASSWORD', 'SELECT id, name FROM Person ORDER BY id'],
    'PostgreSQL' => ['pgsql:host=postgresql;dbname=training', 'student', 'POSTGRES_PASSWORD', 'SELECT id, name FROM person ORDER BY id']
];
function escape(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Две базы данных · ИБ3</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<header><strong>Docker Compose</strong><span>Горб Даниил · ИБ3</span></header>
<h1>Список пользователей</h1>
<p>Данные из двух независимых баз на момент загрузки страницы.</p>
<div class="grid">
<?php foreach ($sources as $title => [$dsn, $user, $passwordKey, $sql]):
    try {
        $db = new PDO($dsn, $user, getenv($passwordKey), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        error_log($title . ' SQLSTATE ' . $error->getCode());
        $rows = null;
    }
?>
<section>
<h2><?= $title ?></h2>
<?php if ($rows === null): ?>
<p class="error">Не удалось загрузить данные</p>
<?php else: ?>
<small>Подключено · Записей <?= count($rows) ?></small>
<table>
<thead><tr><th>ID</th><th>Имя</th></tr></thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr><td><?= (int)$row['id'] ?></td><td><?= escape($row['name']) ?></td></tr>
<?php endforeach ?>
</tbody>
</table>
<?php endif ?>
</section>
<?php endforeach ?>
</div>
</main>
</body>
</html>
