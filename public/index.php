<?php
// TODO: подключить config.php (файл лежит на уровень выше public/)
// TODO: new mysqli(...); при ошибке — показать connect_error, иначе «MySQL OK»
$cfg = require __DIR__ . "/../config.php";
echo "Travel Docker\n";
$mysqli = @new mysqli($cfg["host"], $cfg["user"], $cfg["pass"], $cfg["db"]);
if  ($mysqli-> connect_error){
    echo "Произошла ошибка подключения к БД";
    exit(1);
}
