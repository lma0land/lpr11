<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My site</title>
</head>
<body>

<ul>
    <?php
    $leftMenu= [
        ['link' => 'Home','href' => 'index.php'],
        ['link' => 'About us', 'href' => 'about.php'],
        ['link' => 'Contacts', 'href' => 'contacts.php'],
        ['link' => 'Table', 'href'=> 'table.php'],
        ['link' => 'Calculator', 'href' => 'calc.php']

    ];   
    function drawMenu($leftMenu, $vertical =false){
        if ($vertical){
            echo "<ul>";//элемнты ul расплогаются вертикально то есть обясный список
        } else {
            echo "<ul style='display: flex; gap: 60px; list-style: none;'>"; //элемнты в одну строку, расстояние, убирает точки возле пунктов списка
        }

        foreach ($leftMenu as $item) { // перебирать все эл массива и создает ссылки
        echo "<li><a href='" . $item['href'] . "'>" . $item['link'] . "</a></li>";
    }
    }
    echo "</ul>";    //закрытие списка
?>

<?php
drawMenu($leftMenu); // вертикальное меню
?>
</ul>
</body>
</html>

