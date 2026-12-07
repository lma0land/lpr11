<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $size = ini_get('post_max_size'); //постмахсайз название настройки, ini get получает значет настройки из project ini
    $type = strtolower(substr($size, -1)); // получить символ строки М К или Г потом перевод на нижний регистр

    $size = (int)$size;
    switch ($type) {
        case 'k':
            $size = $size * 1024;
            break;
        
        case 'm':
            $size = $size * 1024*1024;
            break;

        case 'g':
            $size = $size * 1024*1024*1024;
            break;

    }
    ?>
    <p> Максимальный размер отправленных данных <?=$size ?> байт.</p>

</body>
</html>