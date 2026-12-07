<?php 
$title = 'Главная';
$header ='Велком в мой крутой сайт!';
$id = strtolower(strip_tags(trim($_GET['id']??'')));
//гэт ид - получили значение из  адресной строки. трим 
// убирает пробелы лишние по краям. стрип тэегс удаляет хтмл тэги
switch($id){
    case 'about':
        $title = 'О нас';
        $header = 'О нас';
        break;
    case 'contact':
        $title = 'Контакты';
        $header = 'Наши контакты';
        break;

    case 'table':
        $title = 'Таблица умножения';
        $header = 'Таблица умножения';
        break;

    case 'calc':
        $title = 'Калькулятор';
        $header = 'Калькулятор';
        break;    
}

// switch проверяет id и выбирает подохдящее 
include_once 'inc/lib.inc.php'; //подключает файл с кодом (include)
include 'inc/data.inc.php';?>

<?php include 'top.inc.php'; //начало html ?> 
<?php include 'menu.inc.php'; // меню?>

<?php 
switch ($id) {
    case 'about':
        include 'about.php';
        break;

    case 'contact':
        include 'contacts.php';
        break;

    case 'table':
        include 'table.php';
        break;

    case 'calc':
        include 'calc.php';
        break;

    default:
        include 'index.inc.php';
        break;
}?>
<?php include 'bottom.inc.php';// конец хтмл?>


