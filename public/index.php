<?php
// TODO: подключить config.php (файл лежит на уровень выше public/)
// TODO: new mysqli(...); при ошибке — показать connect_error, иначе «MySQL OK»
$cnfg = require __DIR__ . "/../config.php";
echo "Travel Docker\n";
echo "(подключите MySQL)\n";
