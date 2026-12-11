<?php require_once __DIR__.'/config.php'; ?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Уметское городское поселение</title><link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<header><div class="logo_img"><div class="logo"><img class="img" src="img/logo.png" alt="Логотип"></div>
<div class="logo_text"><h1>Уметское городское поселение</h1><h2>Зубово-Полянский район</h2></div>
<div class="menu"><div class="naw"><ul>
<li><a href="#">Сельские поселения</a></li><li><a href="#">Меню сайта</a></li><li><a href="#">Электронная приемная</a></li>
<li><?php if(current_user()): ?><a href="cabinet.php">Личный кабинет</a><?php else: ?><a href="login.php">Вход в личный кабинет</a><?php endif; ?></li>
</ul></div></div></div></header>
<div class="conteiner"><main class="main"><div class="admin"><h3>Администрация поселения</h3>
<div class="admin_head"><div class="img_2"><img class="img_admin" src="img/user-icon-simple-design-free-vector.jpg" alt="">
<div class="admin_info">Глава администрации Уметского городского поселения Зубово-Полянского муниципального района Республики Мордовия</div>
<div><a href="#" class="admin_name">Дроздова Ольга Владимировна</a><p class="phone">[Номер телефона]</p></div></div>
<div class="administration_contackt"><div class="info_2"><p class="adress">431105, Республика Мордовия, Зубово-Полянский район, рп Умет, Почтовая, дом 9,</p><p class="phone_1">8 834 5836762</p><p class="email">[Почта]</p></div></div></div></div></main>
<aside class="aside"><div class="staff"><h4>Сотрудники администрации</h4>
<div class="staff_head"><div class="img_2"><img class="img_staff" src="img/user-icon-simple-design-free-vector.jpg" alt=""><div class="staff_info">Специалист ВУР администрации Уметского городского поселения Зубово-Полянского муниципального района Республики Мордовия<div></div><a class="staff_name" href="#">Куртузова Татьяна Викторовна</a></div></div></div>
<div class="staff_head"><div class="img_2"><img class="img_staff" src="img/user-icon-simple-design-free-vector.jpg" alt=""><div class="staff_info">Специалист администрации Уметского городского поселения Зубово-Полянского муниципального района Республики Мордовия<div></div><a class="staff_name" href="#">Зимовцова Елена Алексеевна</a></div></div></div>
<div class="staff_head"><div class="img_2"><img class="img_staff" src="img/user-icon-simple-design-free-vector.jpg" alt=""><div class="staff_info">Заместитель Главы администрации Уметского городского поселения Зубово-Полянского муниципального района Республики Мордовия<div></div><a class="staff_name" href="#">Парежева Юлия Алексеевна</a></div></div></div>
</div></aside><div class="h6"><h5>Проекты</h5></div><div class="projects">
<a href="#"><img class="img_project" src="img/images.png" alt=""></a><a href="#"><img class="img_project" src="img/image.png" alt=""></a><a href="#"><img class="img_project" src="img/2.jpg" alt=""></a><a href="#"><img class="img_project" src="img/3.jpg" alt=""></a><a href="#"><img class="img_project" src="img/no_name.jpg" alt=""></a></div></div>
<footer><div class="name">2026 © Зубово-Полянский район.</div><input placeholder="Поиск по сайту" name="search"></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script></body></html>