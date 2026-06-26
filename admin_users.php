<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['employee_id'])) {
    die("доступ запрещён");
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$res = mysqli_query($connect, "select is_admin from employees where employee_id = '" . $_SESSION['employee_id'] . "'");
$row = mysqli_fetch_assoc($res);
if ($row['is_admin'] != 1) {
    die("доступ запрещён");
}

if (isset($_GET['ban'])) {
    $id = (int)$_GET['ban'];
    mysqli_query($connect, "update employees set status = 'banned' where employee_id = '$id'");
    echo "<p align='center'><font color='red'>пользователь забанен</font></p>";
}

if (isset($_GET['unban'])) {
    $id = (int)$_GET['unban'];
    mysqli_query($connect, "update employees set status = 'active' where employee_id = '$id'");
    echo "<p align='center'><font color='green'>пользователь разбанен</font></p>";
}
?>

<html>
<head>
<title> управление пользователями </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">управление пользователями</font>
</h2>
<hr color="#ff6b35" size="2" width="80%">

<?php
$result = mysqli_query($connect, "
    select 
        employee_id,
        name_emp,
        position,
        status,
        is_moderator,
        is_admin,
        warnings
    from employees
    order by name_emp
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#ff6b35'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>фио</font></th>";
echo "<th><font color='#ffffff'>должность</font></th>";
echo "<th><font color='#ffffff'>статус</font></th>";
echo "<th><font color='#ffffff'>предупреждений</font></th>";
echo "<th><font color='#ffffff'>действие</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $status_color = $row['status'] == 'banned' ? '#dc3545' : '#28a745';
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['employee_id'] . "</td>";
    echo "<td>" . $row['name_emp'] . "</td>";
    echo "<td>" . $row['position'] . "</td>";
    echo "<td><font color='" . $status_color . "'><b>" . $row['status'] . "</b></font></td>";
    echo "<td>" . $row['warnings'] . "</td>";
    echo "<td>";
    if ($row['employee_id'] != $_SESSION['employee_id']) {
        if ($row['status'] == 'banned') {
            echo "<a href='?unban=" . $row['employee_id'] . "'>разбанить</a>";
        } else {
            echo "<a href='?ban=" . $row['employee_id'] . "' onclick='return confirm(\"забанить пользователя?\")'>забанить</a>";
        }
    } else {
        echo "это вы";
    }
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="profile.php" target='_self'>назад в профиль</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>