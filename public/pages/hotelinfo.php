<?php 
    include_once __DIR__ . "/../../functions/functions.php";
    $db = connect(); ?>
<?php
if (empty($_GET['hotel'])){
    echo '<p class = "text-danger">Отель не существует</p>';
}else {
    echo 'Hello';
}
?>
//сложность On, потому что мы проходимся по каждому элементу списка. 
//Чем больше элементов, тем больше времени нужно чтобы перебрать весб список. 
//Линейная функция.