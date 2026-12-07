<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!--Таблица-->
    <?php
    echo "<table border = '1'>";
    $cols = 5;
    $rows =5;
    for ($i =1; $i <=$rows; $i++){// первый элемент равен 1 и пока он меньше чем роус то увчеличивается на единицу
        echo "<tr>";
        for ($j=1; $j<=$cols; $j++){// такая же схема что и с первым цикло только с колониями
        if ($i==1 || $j==1){
        echo '<td style= "font-weight: bold; text-align: center; background-color:purple;">'
        .($i*$j).'</td>';
        } else {
            echo "<td>".($i*$j)."</td>";
        }   
                    }
        echo "</tr>";
    }
    echo "</table>";
    // if ($i==1 || $j==1){
    //     echo '<td style= "font-weight: bold; text-align: center; background-color: yellow;">'
    //     .($i*$j).'</td>';
    //     } else {
    //         echo "<td>".($i*$j)."</td>";
    //     }
// tr создает строку таблицы
// td ячейка
    ?>
</body>
</html>

