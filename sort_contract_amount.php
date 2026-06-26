<?php
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='general_pages.php' target='_self'>на главную</a></p>";
    exit;
}
?>

<html>
<head>
<title> бухгалтерия - по сумме </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">договоры по сумме</font>
</h2>
<hr color="#ff6b35" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "
    select 
        c.contract_number,
        c.total_amount,
        cnt.name_contr
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    order by c.total_amount desc
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#ff6b35'>";
echo "<th><font color='#ffffff'>№ договора</font></th>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['contract_number'] . "</td>";
    echo "<td>" . $row['name_contr'] . "</td>";
    echo "<td>" . $row['total_amount'] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="contracts_page.php" target='_self'>назад</a> |
<a href="sort_contract_number.php" target='_self'>по номеру</a> |
<a href="sort_contract_contractor.php" target='_self'>по контрагенту</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>