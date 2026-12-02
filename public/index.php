<?php
    include_once __DIR__ . "/../functions/functions.php";
    include_once __DIR__ . "/../functions/create_tables.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <title>Travels</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <header class="col-xs-12 text-center">
                <h1>Travel Agency</h1>
            </header>
        </div>
        <div class="row">
            <nav class="col-xs-12">
                <?php include_once  __DIR__ ."/../pages/menu.php"; ?>
            </nav>
        </div>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    
</body>
</html>