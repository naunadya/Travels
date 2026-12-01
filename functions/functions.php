<?php
    function connect(): mysqli{
        $cfg = require __DIR__ . "/../config.php";
        echo "Travel Docker\n";
        $mysqli = @new mysqli($cfg["host"], $cfg["user"], $cfg["pass"], $cfg["db"]);
        if  ($mysqli-> connect_error){
            echo "Произошла ошибка подключения к БД";
            exit(1);
        }
        return $mysqli;
    }

    function createTables(mysqli $db){
        if (!$db) echo 'Not db';
        $statements = [
            "CREATE TABLE IF NOT EXISTS countries (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            country VARCHAR(200) UNIQUE
            )"
        ];
        foreach ($statements as $i => $sql){
            if (!$db->query($sql)){
                exit('Ошибка при выполнении миграции № '. ($i+1));
            }
        }
    }

?>