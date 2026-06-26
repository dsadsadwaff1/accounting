<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён! <a href='login_page.php'>войти</a></p>";
    exit;
}

$employee_id = $_SESSION['employee_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// проверка, админ ли пользователь
$res = mysqli_query($connect, "SELECT is_admin FROM employees WHERE employee_id = '$employee_id'");
$row = mysqli_fetch_assoc($res);
$is_admin = $row['is_admin'] ?? 0;

// если админ — видит все обращения, если нет — только свои
if ($is_admin) {
    $query = "SELECT t.*, e.name_emp FROM tickets t 
              LEFT JOIN employees e ON t.employee_id = e.employee_id 
              ORDER BY t.created_at DESC";
} else {
    $query = "SELECT * FROM tickets WHERE employee_id = '$employee_id' ORDER BY created_at DESC";
}

$result = mysqli_query($connect, $query);
?>

<html>
<head>
<title> мои обращения </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">мои обращения</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<p align="center"><a href="new_ticket.php">➕ создать обращение</a></p>

<?php
if (mysqli_num_rows($result) == 0) {
    echo "<p align='center'>нет обращений</p>";
} else {
    echo "<table border='1' align='center' cellpadding='8'>";
    echo "<tr bgcolor='#2d6a9f'>";
    echo "<th><font color='#ffffff'>id</font></th>";
    echo "<th><font color='#ffffff'>тема</font></th>";
    if ($is_admin) echo "<th><font color='#ffffff'>автор</font></th>";
    echo "<th><font color='#ffffff'>статус</font></th>";
    echo "<th><font color='#ffffff'>дата</font></th>";
    echo "<th><font color='#ffffff'>действие</font></th>";
    echo "</tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        $status_color = $row['status'] == 'closed' ? '#28a745' : ($row['status'] == 'in_progress' ? '#ffc107' : '#dc3545');
        echo "<tr bgcolor='#ffffff'>";
        echo "<td>" . $row['ticket_id'] . "</td>";
        echo "<td>" . $row['subject'] . "</td>";
        if ($is_admin) echo "<td>" . ($row['name_emp'] ?? 'unknown') . "</td>";
        echo "<td><font color='" . $status_color . "'><b>" . $row['status'] . "</b></font></td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "<td><a href='ticket_detail.php?ticket_id=" . $row['ticket_id'] . "'>открыть</a></td>";
        echo "</tr>";
    }
    echo "</table>";
}

mysqli_close($connect);
?>

<p align="center">
<a href="profile.php" target='_self'>в профиль</a> |
<a href="index_frame.html" target="_top">на главную</a>
</p>

</body>
</html>