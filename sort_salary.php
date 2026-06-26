<html>
<head>
<title> бухгалтерия - по зарплате </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">сотрудники по зарплате</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select * from employees order by salary desc");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>фио</font></th>";
echo "<th><font color='#ffffff'>должность</font></th>";
echo "<th><font color='#ffffff'>зарплата</font></th>";
echo "<th><font color='#ffffff'>дата приёма</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['employee_id'] . "</td>";
    echo "<td>" . $row['name_emp'] . "</td>";
    echo "<td>" . $row['position'] . "</td>";
    echo "<td>" . $row['salary'] . "</td>";
    echo "<td>" . $row['hire_date'] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="general_pages.php" target='_self'>назад</a> |
<a href="sort_name_emp.php" target='_self'>по фамилии</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>