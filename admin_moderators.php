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

if (isset($_POST['set_moderator'])) {
    $user_id = (int)$_POST['user_id'];
    mysqli_query($connect, "update employees set is_moderator = 1 where employee_id = '$user_id'");
    echo "<p align='center'><font color='green'>модератор назначен</font></p>";
}

if (isset($_POST['remove_moderator'])) {
    $user_id = (int)$_POST['user_id'];
    mysqli_query($connect, "update employees set is_moderator = 0 where employee_id = '$user_id'");
    echo "<p align='center'><font color='orange'>права модератора сняты</font></p>";
}
?>

<html>
<head>
<title> управление модераторами </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">управление модераторами</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
$result = mysqli_query($connect, "
    select 
        employee_id,
        name_emp,
        position,
        is_moderator,
        is_admin,
        status
    from employees
    order by name_emp
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>фио</font></th>";
echo "<th><font color='#ffffff'>должность</font></th>";
echo "<th><font color='#ffffff'>модератор</font></th>";
echo "<th><font color='#ffffff'>админ</font></th>";
echo "<th><font color='#ffffff'>статус</font></th>";
echo "<th><font color='#ffffff'>действие</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['employee_id'] . "</td>";
    echo "<td>" . $row['name_emp'] . "</td>";
    echo "<td>" . $row['position'] . "</td>";
    echo "<td>" . ($row['is_moderator'] ? '✅ да' : 'нет') . "</td>";
    echo "<td>" . ($row['is_admin'] ? '✅ да' : 'нет') . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    
    echo "<td>";
    if ($row['employee_id'] != $_SESSION['employee_id']) {
        if ($row['is_moderator']) {
            echo "<form method='post' style='display:inline;'>";
            echo "<input type='hidden' name='user_id' value='" . $row['employee_id'] . "'>";
            echo "<input type='submit' name='remove_moderator' value='снять права'>";
            echo "</form>";
        } else {
            echo "<form method='post' style='display:inline;'>";
            echo "<input type='hidden' name='user_id' value='" . $row['employee_id'] . "'>";
            echo "<input type='submit' name='set_moderator' value='назначить модератором'>";
            echo "</form>";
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