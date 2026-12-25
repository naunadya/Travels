<h3>Комментарии</h3>
<?php
$db = connect();
$selectid = (int) ($_POST["hotelid"] ?? $_GET["hotelid"]);
echo $selectid;
?>

<form action="index.php?page=2" method="post" class="form-inline">
    <select name="hotelid" class="form-control">
        <option value="0"> Выберите отель</option>

        <?php

        if (isset($_POST["addcomment"])) {
            $user = getCurrentUser();

            if ($user === null) {
                echo '<p class="text-danger">Чтобы оставить отзыв войдите на сайт</p>';
            } elseif (addComment((int) $user['id'], $selectid, (int) $_POST['stars'] ?? "", $_POST["comment"] ?? "")) {

            } else {
                echo '<p>Коммент не сохранился </p>';
            }
        }
        ?>

        <?php
        // $selectid = (int) ($_POST["hotelid"] ??0);  
        $hotels = $db->query("select h.id, co.country, ci.city, h.hotel 
        from countries co, cities ci, hotels h
        where co.id = h.countryid and ci.id = h.cityid
        order by co.country, ci.city, h.hotel
 ");

        if ($hotels) {
            while ($row = $hotels->fetch_row()) {
                $hid = (int) $row[0];
                $label = $row[1] . " / " . $row[2] . " / " . $row[3];
                $sel = $hid === $selectid ? " selected" : "";
                echo '<option value = "' . $hid . '"' . $sel . '>' . $label . '</option>';
            }
        }
        echo "</select>";
        echo '<button type="submit" name="showhotel" class= "btn btn-primary">Показать</button>';
        echo "</form>";


        if ($selectid <= 0)
            return;
        $stmt = $db->prepare("SELECT ho.hotel, ho.stars, ho.coast, ho.info, co.country, ci.city
            from countries co
            left join hotels ho on ho.countryid = co.id
            left join cities ci on ho.cityid = ci.id
            where ho.id = ?
            limit 1
        ");

        $stmt->bind_param("i", $selectid);

        $stmt->execute();
        $stmt->bind_result($hotel, $stars, $coast, $info, $country, $city);
        if (!$stmt->fetch()) {
            $stmt->close();
            echo "<p class =\"text-danger\">Отель не найден </p>";
            return;
        }
        $stmt->close();

        echo '<div class="hotel-card well">';
        echo '<h-4>' . $hotel . '</h4>';
        echo '<p class="hotel-meta">';
        echo '<span>' . $country . '</span>';
        echo '<span>' . $city . '</span>';
        echo '<span class="hotel-coast">' . $coast . '</span>';
        renderStars((int) $stars);
        echo '</p>';
        echo '</div>';
        echo '<p> <a href="pages/hotelinfo.php?hotel=' . $selectid . '" target="-blank">Больше информации</a></p>';

        $img = $db->prepare('select imagepath from images where hotelid = ?');
        $img->bind_param("i", $selectid);
        $img->execute();
        $res = $img->get_result();
        echo '<div class = "row" >';
        $has_images = false;
        while ($row = $res->fetch_row()) {
            $has_images = true;
            $src = $row[0];
            echo '<div class ="col-6"  style="margin-bottom:12px" >';
            echo "<img src = \" " . $src . "\" alt =\"\" class = \"img-responsive img-thumbnail \">";
            echo '</div>';
        }
        if (!$has_images) {
            echo '<p class = "text-muted"> Нет загруженных изображений</p>';
        }
        echo '</div>';
        $img->close();


        // функция получения комментариев
        renderApprovedComments($selectid);


        // Проверка авторизации
        if (!isLoggedIn()) {
            echo '<p> Чтобы оставить отзыв, <a href="index.php?page=4"> войдите</a></p>';
        }

        echo '<h4> Ваш отзыв </h4>';
        echo '<form action="index.php?page=2&hotelid=' . $selectid . '" method="post" >';
        echo '<div class="from-group"> ';
        echo '<label for="stars">Оценка</label>';
        echo '<select name="stars" id="stars" class="form-control">';
        for ($i = 5; $i > 0; $i--) {
            echo '<option value ="' . $i . '">' . $i . " ⭐</option>";
        }
        echo '</select></div>';

        echo '<div class="from-group"> ';
        echo '<label for="stars">Комментарий</label>';
        echo '<textarea name="comment" id="comment" class="form-control" rows="8" maxlength="1024"></textarea>';
        echo '</div>';
        echo '<input name="hotelid" value=' . $selectid . ' hidden>';
        echo '<button type="submit" name="addcomment" class="btn btn-primary">Отправить</button>';
        echo '</form>';
        ?>


        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            print_r($_POST);
            //  echo $userId . '/' . $hotelId . '/'.  $comment .'/'. $stars;
            // echo "<script>window.location=\"index.php?hotelid=". $selectid . '\"</script>';
            //     exit;
        }
        ?>