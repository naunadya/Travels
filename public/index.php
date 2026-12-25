<?php 
session_start();

include_once __DIR__ . "\..\\functions\\functions.php";


if(isset($_GET["logout"])){
    logoutUser();
    header("Location: index.php?page=4");
    exit;
}
include_once __DIR__ . "\..\\functions\create_tables.php";
include_once __DIR__ . "/../components/header.php";
 ?>



<div class="row">
    <header class="col-xs-12 text-center">
        <p class="auth-status <?php echo isLoggedIn() ? 'id-in':'' ;?> ">
        <?php 
        echo isLoggedIn()
        ? htmlspecialchars((string) getCurrentUser()['login'], ENT_QUOTES, 'UTF-8')
        : 'не авторизован';
        ?>
        </p>

        <h1>Travel Agency</h1>
    </header>
</div>
<div class="row">
    <nav class="col-xs-12">
        <?php include_once __DIR__ . "/pages/menu.php"; ?>
    </nav>
</div>
<div class="row">
    <?php
    if ($page === 1) {
        include_once __DIR__ . "/pages/tours.php";
    }
    if ($page === 2) {
        include_once __DIR__ . "/pages/comments.php";
    }

    if ($page === 3) {
        include_once __DIR__ . "/pages/registration.php";
    }
    if ($page === 4) {
        include_once __DIR__ . "/pages/login.php";
    }
    if ($page === 6) {
        include_once __DIR__ . "/pages/admin.php";
    }
    ?>
</div>

<?php include_once __DIR__ . "\..\\components\\footer.php"; ?>