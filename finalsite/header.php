<?php require_once __DIR__.'/config.php'; ?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($page_title) ? e($page_title) : 'Уметское городское поселение' ?></title>
<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header>
 <div class="logo_img">
  <div class="logo"><a href="index.php"><img class="img" src="img/logo.png" alt="Логотип"></a></div>
  <div class="logo_text"><h1>Уметское городское поселение</h1><h2>Зубово-Полянский район</h2></div>
  <div class="menu"><nav class="naw"><ul>
   <li><a href="index.php">Главная</a></li>
   <?php if (current_user()): ?>
    <li><a href="cabinet.php">Личный кабинет</a></li><li><a href="logout.php">Выход</a></li>
   <?php else: ?>
    <li><a href="register.php">Регистрация</a></li><li><a href="login.php">Вход в личный кабинет</a></li>
   <?php endif; ?>
  </ul></nav></div>
 </div>
</header>
<main class="inner-page">
<?php show_flash(); ?>
