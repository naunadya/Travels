<h3>Комментарии</h3>
<?php $db=connect(); ?>

<form action="index.php?page=2 method = post" class ="form-inline">
    <select  name = "hotelid" class = "form-control">
        <option value = "0"> Выберите отель</option>

<?php
$selectid = (int) ($_POST["hotelid"] ??0);  
$hotels = $db->query("select h.id, co.country, ci.city, h.hotel 
        from countries co, cities ci, hotels h
        where co.id = h.countryid and ci.id = h.cityid
        order by co.country, ci.city, h.hotel
 ");
 if($hotels){
    while($row = $hotels->fetch_row()){
        $hid = (int) $row[0];
        $label =$row[1]. " / ". $row[2]." / ". $row[3];
        $sel = $hid === $selectid ?  " selected" :"";
        echo '<option value = "' . $hid .'"' . $sel . '>' . $label .'</option>';
    }
 }
 echo "</select>";
 echo '<button type = "submit" name = "showhotel" class= "btn btn-primary">Показать</button>';
echo "</form>";
?>