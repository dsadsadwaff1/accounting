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
<title> бухгалтерия - по контрагенту </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">договоры по контрагенту</font>
</h2>
<hr color="#ff6b35" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "
    select 
        cnt.name_contr,
        count(c.contract_id) as count_contracts,
        sum(c.total_amount) as total_sum
    from contractors cnt
    left join contracts c on cnt.contractor_id = c.contractor_id
    group by cnt.contractor_id
    order by cnt.name_contr
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#ff6b35'>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>количество договоров</font></th>";
echo "<th><font color='#ffffff'>общая сумма</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['name_contr'] . "</td>";
    echo "<td>" . $row['count_contracts'] . "</td>";
    echo "<td>" . $row['total_sum'] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="contracts_page.php" target='_self'>назад</a> |
<a href="sort_contract_number.php" target='_self'>по номеру</a> |
<a href="sort_contract_amount.php" target='_self'>по сумме</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>