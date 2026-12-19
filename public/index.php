<?php
include_once __DIR__ . "\..\\functions\\functions.php";
include_once __DIR__ . "\..\\functions\create_tables.php";
?>

<?php include_once __DIR__ . "/../components/header.php"; ?>



<div class="row">
    <header class="col-xs-12 text-center">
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
    ?>
</div>

<?php include_once __DIR__ . "\..\\components\\footer.php"; ?>