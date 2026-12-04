<?php $db = connect(); ?>

<h2>Туры</h2>
<hr>
<form action="/index.php?page=1" method="post">
    <select name="countryid" class="form-control" style="max-width: 280px; display: inline-block;">
        <option value="0">Выберите страну</option>

<?php
    $res = $db->query("SELECT * FROM countries order by country");

    $selectedCountry = isset($_POST['countryid']) ? (int) $_POST['countryid'] : 0;

    if ($res) {
        while ($row = $res->fetch_row()) {
            $countryid = $row[0];
            $country = $row[1];
            echo "<option value='$countryid' " . ($selectedCountry == $countryid ? "selected" : "") . ">$country</option>";
        }

        $res->free();
    }
?>
        </select>

        <button type="submit" name="selcountry" class="btn btn-xs btn-primary">Выбрать страну</button>

        <select name="cityid" class="form-control" style="max-width: 280px; display: inline-block;">
            <option value="0">Выберите город</option>

    <?php
        if (isset($_POST['selcountry']) || isset($_POST['selcity'])) {
            $countryid = (int) ($_POST['countryid'] ?? 0);

            if ($countryid > 0) {
                echo "<br><br>";
                
                $stmt = $db->prepare("SELECT id, city FROM cities WHERE countryid = ?");
                $stmt->bind_param("i", $countryid);
                $stmt->execute();

                $res = $stmt->get_result();

                $selectedCity = isset($_POST['cityid']) ? (int) $_POST['cityid'] : 0;

                while ($row = $res->fetch_row()) {
                    $cityid = (int) ($row[0] ?? 0);
                    $cityName = htmlspecialchars($row[1], ENT_QUOTES, 'UTF-8');

                    $selCity = $cityid == $selectedCity ? " selected" : "";

                    echo '<option value="' . $cityid . '"' . $selCity . ">" .$cityName . "</option>";
                }
                 $res->free();
            }
            
        }
    ?>
    </select>

    <button type="submit" name="selcity" class="btn btn-xs btn-primary">Выбрать город</button>

</form>
<?php
    if (isset ($_POST['selcity'])){
        $cityid = (int) ($_POST['cityid'] ?? 0);
        if ($cityid>0){
            $stmt = $db -> prepare("SELECT co.country, ci.city, ho.hotel, ho.coast, ho.stars, ho.id 
                        from countries co, hotels ho, cities ci
                        where ho.cityid = ci.id and ho.countryid=co.id and ci.id = ? ");
            $stmt->bind_param("i", $cityid);
            $stmt->execute();

            $res = $stmt->get_result();
            echo '<table class ="table table-stripes tbtours text-center" style = "margin-top: 20-px">';
            echo '<thead><tr><th>Hotel</th><th>Country</th><th>City</th><th>Price</th><th>Stars</th><th>Links</th></tr></thead>';
            echo '<tbody>';

            while ($row = $res->fetch_row()) {
                $country = htmlspecialchars($row[0], ENT_QUOTES, 'UTF-8');
                $city = htmlspecialchars($row[1], ENT_QUOTES, 'UTF-8');
                $hotel = htmlspecialchars($row[2], ENT_QUOTES, 'UTF-8');
                $coast = htmlspecialchars($row[3], ENT_QUOTES, 'UTF-8');
                $stars = htmlspecialchars($row[4], ENT_QUOTES, 'UTF-8');
                $id = htmlspecialchars($row[5], ENT_QUOTES, 'UTF-8');

                echo '<tr>';
                echo '<td>' . $hotel . '</td>';
                echo '<td>' . $country . '</td>';
                echo '<td>' . $city . '</td>';
                echo '<td>' . (int) $coast . '</td>';
                echo '<td>' . (int) $stars . '</td>';
      
                echo '<td><a href = "/../pages/hotelinfo.php?hotel=' . $id . ' ">Подробнее</a></td>';
                
                echo '</tr>';
            }

            echo '</tbody>';
            echo'</table>';
            $stmt->close();
        }
    } 
?>
