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
?>

<html>
<head>
<title> логи системы </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">логи системы</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
$filter_user = isset($_GET['user']) ? (int)$_GET['user'] : '';
$filter_action = isset($_GET['action']) ? $_GET['action'] : '';

$where = [];
if ($filter_user) {
    $where[] = "l.employee_id = '$filter_user'";
}
if ($filter_action) {
    $where[] = "l.action like '%$filter_action%'";
}
$where_sql = !empty($where) ? "where " . implode(" and ", $where) : "";

$result = mysqli_query($connect, "
    select 
        l.log_id,
        l.action,
        l.ip,
        l.created_at,
        e.name_emp
    from logs l
    left join employees e on l.employee_id = e.employee_id
    $where_sql
    order by l.created_at desc
    limit 100
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>пользователь</font></th>";
echo "<th><font color='#ffffff'>действие</font></th>";
echo "<th><font color='#ffffff'>ip</font></th>";
echo "<th><font color='#ffffff'>дата</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['log_id'] . "</td>";
    echo "<td>" . ($row['name_emp'] ?? 'система') . "</td>";
    echo "<td>" . $row['action'] . "</td>";
    echo "<td>" . $row['ip'] . "</td>";
    echo "<td>" . $row['created_at'] . "</td>";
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