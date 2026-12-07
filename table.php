<?php
$cols = 10;
$rows = 10;
$color = 'yellow';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cols = abs((int) $_POST['cols']);
    $rows = abs((int) $_POST['rows']);
    $color = trim(strip_tags($_POST['color']));
}

$cols = $cols ? $cols : 10;
$rows = $rows ? $rows : 10;
$color = $color ? $color : 'yellow';

drawTable($cols, $rows, $color);
?>
<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="POST">
    <p>
        Количество столбцов:
        <input type="text" name="cols" value ="<?=$cols?>">
    </p>

    <p>
        Количество строк:
        <input type="text" name="rows" value ="<?=$rows?>">
    </p>

    <p>
        Цвет:
        <input type="text" name="color"  value="<?= htmlspecialchars($color) ?>">
    </p>

    <input type="submit" value="Создать таблицу">
</form>