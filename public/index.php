<?php
// public/index.php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

use App\Db;

$title = 'Конференции.РФ';
$rooms = [];
$error = null;

try {
    $rooms = Db::pdo()->query('SELECT name FROM rooms ORDER BY id')->fetchAll();
} catch (PDOException $e) {
    $error = 'Не удалось получить данные. Проверьте подключение к базе.';
}

require __DIR__ . '/../views/header.php';
?>
<h1>Бронирование помещений для конференций</h1>

<?php if ($error): ?>
  <p class="alert alert-error"><?= e($error) ?></p>
<?php else: ?>
  <p>Доступные помещения:</p>
  <ul>
    <?php foreach ($rooms as $room): ?>
      <li><?= e($room['name']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php require __DIR__ . '/../views/footer.php'; ?>