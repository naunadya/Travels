<?php
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;


?>


<ul class ="nav nav-tabs nav-justified">
    <li class="nav-item">
        <a href="/index.php?page=1" class "nav-link">Туры</a> 
    </li>
        <li class="nav-item">
        <a href="/index.php?page=2" class "nav-link">Комментарий</a> 
    </li>
        <li class="nav-item">
        <a href="/index.php?page=3" class "nav-link">Регистрация</a> 
    </li>
        <li class="nav-item">
        <?php
        $buttonTitle =  isLoggedIn() ? "Личный кабинет" : "Вход";
        echo '<a href="/index.php?page=4" class="nav-link">'. $buttonTitle .'</a>';
        ?>
    </li>
</ul>
