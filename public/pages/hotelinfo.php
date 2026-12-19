<?php 
    include_once __DIR__ . "/../../functions/functions.php";
    $db = connect(); ?>

<?php include_once __DIR__ . "/../../components/header.php";?>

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
echo '<p class ="lead text-center">' . $hinfo . "</p>";

echo '<div class="row"><div class="col-md-8 col-md-offset-2 text-center">';
echo '<p><span class="label label-info">Галерея</span></p>';
echo '<ul id = "gallery">';

$img = $db->prepare("SELECT imagepath from images where hotelid = ? ");
$img->bind_param("i", $hotelid);
$img->execute();

$res = $img-> get_result();
while($row = $res->fetch_row()){
    echo '<li><img src=" ' . $row[0] . ' " alt = ""></li>';
}
$img->close();

echo '</ul></div></div>';
?>
