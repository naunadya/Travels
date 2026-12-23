<?php
    if(isAdmin()){
       echo "<script>window.location='index.php?page=6'</script>";
    }
    if (isLoggedIn()){
        $login = getCurrentUser()['login'];
        echo '<p class ="text-seccess">Вы вошли как <strong>' . $login . "</strong></p>";
        echo '<p><a href="index.php?page=2">Оставить отзыв</a></p>';
        echo '<p><a href="index.php?logout=1">Выйти</a></p>';
        return;
    }

    if(isset($_POST["loginbtn"]) && loginUser($_POST["login"], $_POST["pass"] ??"")){
        $target = isAdmin()? '6' : '2';
        echo "<script>window.location='index.php?page=" . $target . "'</script>";
        exit;
    }
    

?>
<form action="index.php?page=4" method = "post">
    <div class="form-group">
        <label for="login">Логин</label>
        <input type="text" name="login" id="login" class="form-control">
    </div>
    <div class="form-group">
        <label for="pass">Пароль</label>
        <input type="password" name="pass" id="pass" class="form-control">
    </div>
    <button type = "submit" class = "btn btn-primary" name="loginbtn">Войти</button>
</form>

    