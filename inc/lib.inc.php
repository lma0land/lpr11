<?php function drawMenu($leftMenu, $vertical =false){
        if ($vertical){
            echo "<ul>";//элемнты ul расплогаются вертикально то есть обясный список
        } else {
            echo "<ul style='display: flex; gap: 60px; list-style: none;'>"; //элемнты в одну строку, расстояние, убирает точки возле пунктов списка
        }

        foreach ($leftMenu as $item) { // перебирать все эл массива и создает ссылки
            echo "<li><a href='" . $item['href'] . "'>" . $item['link'] . "</a></li>";
    }

        echo "</ul>";    //закрытие списка
    }
        
?>

    
    <?php //Таблица 

function drawTable($cols, $rows, $color) {
    echo "<table border='1'>";

    for ($i = 1; $i <= $rows; $i++) {
        echo "<tr>";

        for ($j = 1; $j <= $cols; $j++) {

            if ($i == 1 || $j == 1) {
                echo '<td style="font-weight: bold; text-align: center; background-color:'
                . $color . ';">' . ($i * $j) . '</td>';
            } else {
                echo "<td>" . ($i * $j) . "</td>";
            }
        }

        echo "</tr>";
    }

    echo "</table>";
}
    // if ($i==1 || $j==1){
    //     echo '<td style= "font-weight: bold; text-align: center; background-color: yellow;">'
    //     .($i*$j).'</td>';
    //     } else {
    //         echo "<td>".($i*$j)."</td>";
    //     }
    // tr создает строку таблицы
    // td ячейка

?>