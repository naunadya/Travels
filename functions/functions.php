<?php
    function connect(): mysqli{
        $cfg = require __DIR__ . "/../config.php";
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
            )",
            "create table if not exists cities(
            id int not null auto_increment primary key,
            city varchar(200) not null,
            countryid int not null,
            unique key ucity(city, countryid),
            foreign key (countryid) references countries(id) on delete cascade
            )",
            "create table if not exists hotels(
            id int not null auto_increment primary key,
            hotel varchar(200) not null,
            cityid int not null,
            countryid int not null,
            stars int,
            coast int,
            info varchar (200),
            foreign key (cityid) references cities(id) on delete cascade,
            foreign key (countryid) references countries(id) on delete cascade
            )",


            // create table if not exists hotels(
            // id int not null auto_increment primary key,
            // hotel varchar(200) not null,
            // cityid int not null,
            // countryid int not null,
            // starts int,
            // cost int,
            // info varchar(200),
            // foreign key (cityid) references cities(id) on delete cascade,
            // foreign key (countryid) references countries(id) on delete cascade
     

        ];
        foreach ($statements as $i => $sql){
            if (!$db->query($sql)){
                exit('Ошибка при выполнении миграции № '. ($i+1));
            }
        }
    }
?>