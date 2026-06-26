<?php
session_start();

$contractor_id = $_GET['contractor_id'];

if (empty($contractor_id)) {
    echo "<p align='center'>контрагент не найден</p>";
    echo "<p align='center'><a href='contractors_page.php' target='_self'>назад</a></p>";
    exit;
}
?>

<html>
<head>
<title> подробно о контрагенте </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">подробно о контрагенте</font>
</h2>
<hr color="#ff6b35" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select * from contractors where contractor_id = '$contractor_id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<p align='center'>контрагент не найден</p>";
    echo "<p align='center'><a href='contractors_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr><td><b>id:</b></td><td>" . $row['contractor_id'] . "</td></tr>";
echo "<tr><td><b>название:</b></td><td>" . $row['name_contr'] . "</td></tr>";
echo "<tr><td><b>инн:</b></td><td>" . $row['inn'] . "</td></tr>";
echo "<tr><td><b>адрес:</b></td><td>" . $row['legal_address'] . "</td></tr>";
echo "<tr><td><b>тип:</b></td><td>" . $row['type'] . "</td></tr>";
echo "</table>";

// договоры контрагента
echo "<h3 align='center'>договоры с контрагентом</h3>";

$result = mysqli_query($connect, "
    select 
        c.contract_number,
        c.total_amount,
        e.name_emp
    from contracts c
    join employees e on c.employee_id = e.employee_id
    where c.contractor_id = '$contractor_id'
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#ff6b35'>";
echo "<th><font color='#ffffff'>№ договора</font></th>";
echo "<th><font color='#ffffff'>менеджер</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "</tr>";

while ($row2 = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row2['contract_number'] . "</td>";
    echo "<td>" . $row2['name_emp'] . "</td>";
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
<a href="contractors_page.php" target='_self'>назад</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>