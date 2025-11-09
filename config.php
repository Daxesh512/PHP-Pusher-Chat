<?php
use Medoo\Medoo;
use Pusher\Pusher;

require_once 'vendor/autoload.php';

$pusher = new Pusher(
    'pusher_key',
    'pusher_secret',
    'pusher_id',
    ['cluster' => 'ap2']
);

$database = new Medoo([
	'type' => 'mysql',
	'host' => 'localhost',
	'database' => 'pusher',
	'username' => 'root',
	'password' => 'apkapikapm12',
	'charset' => 'utf8mb4',
	'collation' => 'utf8mb4_unicode_ci',
	'port' => 3306,
]);