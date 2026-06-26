<?php
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

$name_contr = trim($_POST['name_contr']);
$inn = trim($_POST['inn']);
$legal_address = trim($_POST['legal_address']);
$type = $_POST['type'];

if (empty($name_contr) || empty($inn) || empty($legal_address) || empty($type)) {
    echo "<p align='center'><font color='red'>заполните все поля!</font></p>";
    echo "<p align='center'><a href='contractors_page.php' target='_self'>назад</a></p>";
    exit;
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$query = "insert into contractors (name_contr, inn, legal_address, type) 
          values ('$name_contr', '$inn', '$legal_address', '$type')";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p align='center'><font color='red'>ошибка при добавлении: " . mysqli_error($connect) . "</font></p>";
    echo "<p align='center'><a href='contractors_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<p align='center'><font color='green' size='4'><b>контрагент добавлен!</b></font></p>";
echo "<p align='center'><a href='contractors_page.php' target='_self'>назад</a></p>";

mysqli_close($connect);
?>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>