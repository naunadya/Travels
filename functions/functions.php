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
            stars int not null,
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

    function isAdmin(): bool{
        $user = getCurrentUser();
        return $user!==null && $user['role'] ==='admin';

    }
    function getCurrentUser(): ?array{
       if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])){
        return null;
       }
       return $_SESSION['user'];
    }
    function isLoggedIn(): bool{
        return  getCurrentUser()!==null;
    }

    function loginUser(string $login, string $password) : bool {
        $login = trim($login);
        $password = trim($password);

        if($login==='' || $password=== ''){
            echo '<p class="text-danger">Введите логин и пароль</p>';
            return false;
        }

        $db = connect();
        $stmt = $db->prepare("select u.id, u.login, u.pass, r.name
                from users u
                left join roles r on r.id =u.roleid
                where login=? limit 1");
        if(!$stmt){
            echo '<p class "text-danger">Ошибка Входа</p>';
            return false;
        }
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $stmt->bind_result($userId,$dbLogin, $dbPass, $roleName);
        if(!$stmt->fetch() || !password_verify($password, (string) $dbPass)){
            $stmt->close();
            echo '<p class="text-danger">Неверный логин или пароль</p>';
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'=>$userId,
            'login'=> (string) $dbLogin,
            'role'=>(string) $roleName
        ];
        return true;
        $stmt->close();
    }


    function logoutUser(): void{
        $_SESSION = [];
        if (session_status()==PHP_SESSION_ACTIVE){
            session_destroy();
        }
    }
    function renderApprovedComments(int $hotelid) :void {
        $db = connect();
        $stmt = $db->prepare('SELECT u.login, c.comment, c.stars FROM comments c 
        JOIN users u on u.id = c.userid 
        where c.hotelid = ? and approved=true
        order by c.id desc' );

        if(!$stmt){
            echo '<p class="text-muted">Отзывы пока недоступны</p>';
            return;
        }
        $stmt->bind_param('i', $hotelid);
        $stmt->execute();

        $res = $stmt->get_result();

        echo '<h4>Отзывы потесителей</h4>';
        if (!$res || $res->num_rows === 0){
             echo '<p class="text-muted">Подтвержденных отзывов пока нет</p>';
             $stmt->close();
             return;
        }       
        echo '<div class="reviews">';
        while ($row = $res->fetch_assoc()) {
            echo '<div class="well review-card"> ';
            echo '<p><strong>' .  $row["login"].'</strong> - <span class="review-stars">';
            renderStars((int)$row["stars"]);
            echo '<p>'. $row["comment"] .'</p>';
            echo '</div>';
        }
        echo '</div>';
        $stmt->close();
    }

    function renderStars(int $stars){
        echo '<span class="hotel-stars">';
         for ($i = 0; $i< (int)$stars; $i++){
            echo '⭐ ';
            }
        echo '</span>';
    }

    function addComment(int $userId, int $hotelId, int $stars, string $comment) :bool {
        echo "stars" .  $stars;
        $comment = trim($comment);
        if ($userId<=0 ||  $hotelId <=0){
            echo '<p class="text-danger">Нельзя сохранить отзыв</p>';
            return false;
        }
        if ($comment === "" || mb_strlen($comment)>1024){
            echo '<p class="text-danger">Текс отзыва обязателен и не должен быть больше 1024 символов</p>';
            return false;
        }
        if ($stars <1 || $stars >5){
            echo '<p class="text-danger">Оценка должна быть от 1 до 5</p>';
            return false;
        }
        $db = connect();
        $stmt = $db->prepare('insert into comments (userid, hotelid, stars, comment, approved)
        values (?, ?, ?, ?, false)');


        if(!$stmt){
            echo '<p class="text-muted">Не удалось сохранить отзыв. Попробуйте позже</p>';
            return false;
        }
        $stmt->bind_param('iiis', $userId,  $hotelId, $stars, $comment);
        $ok = $stmt->execute();
        $stmt->close();

        if(!$ok){
             echo '<p class="text-muted">Не удалось сохранить отзыв, попробуйте позже</p>';
            return false;
        }
        return true;
        
    }
?>