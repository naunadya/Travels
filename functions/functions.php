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
            "CREATE TABLE IF NOT EXISTS images(
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            imagepath VARCHAR(255),
            hotelid int not null,
            foreign key (hotelid) references hotels(id) on delete cascade
            )",
            "CREATE TABLE IF NOT EXISTS roles(
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name varchar (32)
            )",
            "CREATE TABLE IF NOT EXISTS users(
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            login VARCHAR(32) unique,
            pass VARCHAR(255),
            email VARCHAR(255),
            discount int,
            roleid int,
            foreign key (roleid) references roles(id) on delete cascade
            )",
            "CREATE TABLE IF NOT EXISTS comments(
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            userid int not null,
            hotelid int not null,
            comment VARCHAR(1024) not null,
            approved bool null,
            foreign key (userid) references users(id) on delete cascade,
            foreign key (hotelid) references hotels(id) on delete cascade
            )"
    
        ];
        foreach ($statements as $i => $sql){
            if (!$db->query($sql)){
                exit('Ошибка при выполнении миграции № '. ($i+1));
            }
        }
    }

    function register(string $login, string $password, string $email): bool{
        $login = trim($login);
        $email = trim($email);
        $password = trim($password);

        if ($login ==="" || $password === "" || $email=== ""){
            echo '<p class "text-danger">Все поля должны быть заполнены </p>';
            return false;
        }

        if (strlen($login)<3 || strlen($login)>30 ||strlen($password)<3 || strlen($password)>30){
            echo '<p class "text-danger">Логин не может быть меньше 3 и больше 30</p>';
            return false;
        }
        $db = connect();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("insert into users (login, pass, email, roleid) values (?, ?, ?, (Select id from roles where name = 'user' limit 1))");
        if(!$stmt){
            echo '<p class "text-danger">Ошибка сервера</p>';
            return false;
        }
        $stmt->bind_param('sss', $login, $hash,  $email);
        if(!$stmt->execute()){
            if ($db->errno===1062){
                 echo '<p class "text-danger">Логин уже существует в базе данных</p>';
            }else{
                echo '<p class "text-danger">Ошибка сервера</p>';
            }
            $stmt->close();
            return false;

        };

    
        return true;
    }
?>