<?php
// TODO: хост — имя сервиса Compose («db»), не localhost
// Пароль возьмите из .env (MYSQL_ROOT_PASSWORD), например через getenv()

return [
  "host" => getenv("MYSQL_HOST"),
  "user" => getenv("MYSQL_USER"),
  "pass" => getenv("MYSQL_ROOT_PASSWORD"),
  "db"   => "travels",
];
