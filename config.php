<?php
// TODO: хост — имя сервиса Compose («db»), не localhost
    require_once __DIR__ . '/vendor/autoload.php';
    use Dotenv\Dotenv;
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    
return [
  "host" => $_ENV["MYSQL_HOST"],
  "user" => $_ENV("MYSQL_USER"),
  "pass" => $_ENV("MYSQL_ROOT_PASSWORD"),
  "db"   => "travels",
];
