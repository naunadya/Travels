<?php
    $db = connect();
?>

<h2>Туры</h2>
<hr>
<form action = "/index.php?page=1" method = 'post'>
    <select name = 'countryid' class= 'form-control' style = 'max-widht; 280px; display: inline-block;'>
    <option value ="0">Выберите страну</option>

 <?php 
    $res = $db->query("SELECT * FROM countries order by country");
    $selectedCountry = isset($_POST['countyid']) ? (int) $_POST['countryid'] : 0;
    if ($res){
         while ($row = $res->fetch_row()){
            $countryid = $row[0];
            $country =$row[1];
            echo "<option value = '$countryid' ". ($selectedCountry == $countryid ? "selected" : "") . ">$country</option>";
         }
         $res ->free();
    }
?>
        </select>
    <button type = "submit" name ='selcountry' class = 'btn btn-xs btn-primary'>Выбрать страну</button>

    <select name = 'cityid' class= 'form-control' style = 'max-widht; 280px; display: inline-block;'>
    <option value ="0">Выберите город</option>
<?php
if (isset($_POST ['selcountry']) || isset ($_POST['selcity'])){
    $countryid = (int) ($_POST['countryid'] ?? 0);
    if ($countryid>0){
        echo "<br><br>";
        $stmt = $db -> prepare("SELECT id, city FROM cities WHERE countryid = ? ");
        $stmt->bind_param("i", $countryid);
        $stmt->execute();
        $res = $stmt->get_result();
        $selectedCity =  isset($_POST['cityid']) ? (int) $_POST['cityid'] : 0;

        while ($row = $res->fetch_row()){
            $cityid =(int) ($row[0] ?? 0);
            $cityName =$row[1];
            $selCity = $cityid ==$selectedCity ? "selected"  : "";
            echo '<option value=' . $cityid . '"' . $selCity . ">" .$cityName . "</option>";
         }
    } 
}
?>

  </select>
    <button type = "submit" name ='selcity' class = 'btn btn-xs btn-primary'>Выбрать город</button>
</form>