<?php
session_start();

$login = $_POST['login'];
$password = $_POST['password'];

$login = trim($login);
$password = trim($password);

if (empty($login) || empty($password)) {
    echo "<p align='center'><font color='red'>введите логин и пароль!</font></p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>назад</a></p>";
    exit;
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select employee_id from login_password 
          where login = '$login' and password = sha1('$password')");
$row = mysqli_fetch_row($result);

if (!$row || $row[0] <= 0) {
    echo "<p align='center'><font color='red'>логин и пароль неверны!</font></p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$employee_id = $row[0];

$result = mysqli_query($connect, "select name_emp from employees where employee_id = '$employee_id'");
$emp = mysqli_fetch_assoc($result);

$_SESSION['employee_id'] = $employee_id;
$_SESSION['name_emp'] = $emp['name_emp'];

mysqli_close($connect);

echo "<p align='center'><font color='green' size='4'><b>добро пожаловать, " . $emp['name_emp'] . "!</b></font></p>";
echo "<p align='center'><a href='general_pages.php' target='_self'>к сотрудникам</a></p>";
exit;
?>