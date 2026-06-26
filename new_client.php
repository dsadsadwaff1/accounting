<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (empty($_POST)) {
    echo "<p align='center'><font color='red'>данные не переданы!</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    exit;
}

$name_emp = trim($_POST['name_emp']);
$position = trim($_POST['position']);
$salary = trim($_POST['salary']);
$hire_date = trim($_POST['hire_date']);
$login = trim($_POST['login']);
$password = trim($_POST['password']);

if (empty($name_emp) || empty($position) || empty($salary) || empty($hire_date) || empty($login) || empty($password)) {
    echo "<p align='center'><font color='red'>заполните все поля!</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    exit;
}

$hire_date = date('Y-m-d', strtotime($hire_date));

if ($hire_date == '1970-01-01') {
    echo "<p align='center'><font color='red'>неверный формат даты!</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    exit;
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    echo "<p align='center'><font color='red'>ошибка подключения</font></p>";
    exit;
}

$result = mysqli_query($connect, "select employee_id from employees 
          where name_emp = '$name_emp' and position = '$position' and salary = '$salary'");
$row = mysqli_fetch_row($result);

if ($row && $row[0] > 0) {
    echo "<p align='center'><font color='red'>сотрудник уже зарегистрирован!</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$result = mysqli_query($connect, "select employee_id from login_password 
          where login = '$login'");
$row = mysqli_fetch_row($result);

if ($row && $row[0] > 0) {
    echo "<p align='center'><font color='red'>такой логин уже существует!</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$query1 = "insert into employees (name_emp, position, salary, hire_date) 
           values ('$name_emp', '$position', '$salary', '$hire_date')";
$result1 = mysqli_query($connect, $query1);

if (!$result1) {
    echo "<p align='center'><font color='red'>ошибка при добавлении сотрудника</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$employee_id = mysqli_insert_id($connect);

$query2 = "insert into login_password (employee_id, login, password) 
           values ('$employee_id', '$login', sha1('$password'))";
$result2 = mysqli_query($connect, $query2);

if (!$result2) {
    echo "<p align='center'><font color='red'>ошибка при добавлении логина</font></p>";
    echo "<p align='center'><a href='registration.html' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<p align='center'><font color='green' size='4'><b>регистрация прошла успешно!</b></font></p>";
echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";

mysqli_close($connect);
?>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>