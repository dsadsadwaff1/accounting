<?php
session_start();

$employee_id = $_GET['employee_id'];

if (empty($employee_id)) {
    echo "<p align='center'>сотрудник не найден</p>";
    echo "<p align='center'><a href='general_pages.php' target='_self'>назад</a></p>";
    exit;
}
?>

<html>
<head>
<title> подробно о сотруднике </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">подробно о сотруднике</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select * from employees where employee_id = '$employee_id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<p align='center'>сотрудник не найден</p>";
    echo "<p align='center'><a href='general_pages.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr><td><b>id:</b></td><td>" . $row['employee_id'] . "</td></tr>";
echo "<tr><td><b>фио:</b></td><td>" . $row['name_emp'] . "</td></tr>";
echo "<tr><td><b>должность:</b></td><td>" . $row['position'] . "</td></tr>";
echo "<tr><td><b>зарплата:</b></td><td>" . $row['salary'] . " руб.</td></tr>";
echo "<tr><td><b>дата приёма:</b></td><td>" . $row['hire_date'] . "</td></tr>";
echo "</table>";

// договоры сотрудника
echo "<h3 align='center'>договоры сотрудника</h3>";

$result = mysqli_query($connect, "
    select 
        c.contract_number,
        c.total_amount,
        cnt.name_contr
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    where c.employee_id = '$employee_id'
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>№ договора</font></th>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "</tr>";

while ($row2 = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row2['contract_number'] . "</td>";
    echo "<td>" . $row2['name_contr'] . "</td>";
    echo "<td>" . $row2['total_amount'] . "</td>";
    echo "</tr>";
}

if (mysqli_num_rows($result) == 0) {
    echo "<tr><td colspan='3' align='center'>нет договоров</td></tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="general_pages.php" target='_self'>назад</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>