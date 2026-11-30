<?php
// TODO: хост — имя сервиса Compose («db»), не localhost
// Пароль возьмите из .env (MYSQL_ROOT_PASSWORD), например через getenv()

return [
  "host" => "db",
  "user" => "root",
  "pass" => getenv("MYSQL_ROOT_PASSWORD"),
  "db"   => "travels",
];
