<h3>Форма регистрации</h3>
        <?php
        if (!isset($_POST["regbtn"])) {
            ?>
            <form action="index.php?page=3" method=post>
                <div class="form-group">

                    <label for="login">Логин: </label>
                    <input type="text" class="form-control" name="login" id="login">
                </div>
                <div class="form-group">

                    <label for="pass1">Пароль: </label>
                    <input type="password" class="form-control" name="pass1" id="pass1">
                </div>
                <div class="form-group">

                    <label for="pass2">Подтвердите пароль: </label>
                    <input type="password" class="form-control" name="pass2" id="pass2">
                </div>
                <div class="form-group">

                    <label for="email">Почта: </label>
                    <input type="email" class="form-control" name="email" id="email">
                </div>
                <button type="submit" class="btn btn-primary" name="regbtn">Регистрация</button>
            </form>

        <?php
        } else {
            $pass1 = $_POST["pass1"]?? "";
            $pass2 = $_POST["pass2"]??"";

            if($pass1!==$pass2){
                echo '<p class "text-danger">Пароли не совпадают </p>';
            } elseif (register($_POST["login"]?? "", $pass1, $_POST["email"]?? "")) {
                echo '<p class "text-success">Новый  пользователь создан</p>';

            }

        }
        ?>