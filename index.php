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
    foreach ($leftMenu as $item){
        echo "<li><a href='".$item['href']."'>".$item['link']."</a></li>";
    }      
?>
</ul>
</body>
</html>

