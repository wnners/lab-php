<?php
header('Content-Type: text/html; charset=utf-8');

spl_autoload_register(function ($className) {
    $dirs = [__DIR__ . '/classes/', __DIR__ . '/'];
    foreach ($dirs as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$user1 = new User('Артом', 'artom', '1111');
$user2 = new User('Коста', 'kosta', '2222');
$user3 = new User('Рамо', 'ramo', '3333');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();



$user = new SuperUser('Админ', 'admin', 'secret', 'administrator');
$user->showInfo();


echo '<pre>';
print_r($user->getInfo());
echo '</pre>';


echo 'Авторизация (верные данные): ';
var_dump($user->auth('admin', 'secret'));
echo '<br>Авторизация (неверные данные): ';
var_dump($user->auth('admin', 'wrong'));
echo '<br><br>';


echo 'Всего обычных пользователей: ' . User::$count . '<br>';
echo 'Всего супер-пользователей: ' . SuperUser::$count . '<br><br>';
