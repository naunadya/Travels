<?php 
    include_once __DIR__ . "/../../functions/functions.php";
    $db = connect(); ?>
<?php
if (empty($_GET['hotel'])){
    echo '<p class = "text-danger">Отель не существует</p>';
}
$hotelid = (int) $_GET['hotel'];
// $db = connect();
$stmt = $db->prepare("SELECT  hotel, stars, coast, info from hotels where id = ? limit 1");
$stmt->bind_param("i", $hotelid);
$stmt->execute();
$stmt->bind_result($hname, $hstars, $hcoast, $hinfo);
if (!$stmt->fetch()){
    echo '<p class = "text-danger">Отель не найден</p>';
}
$stmt->close();
echo '<h2 class ="text-uppercase text-center">' . $hname . "<h2>";
echo '<p class ="text-uppercase text-center">' . $hcoast . "<p>";
echo '<p class ="text-uppercase text-center stars">';
for ($i=0; $i<(int) $hstars; $i++){
    echo '<span class = "star">*</span>';

}
echo "<p>"; 
?>
