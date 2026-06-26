<?php
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён! войдите в систему</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}
?>

<html>
<head>
<title> договоры </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">все договоры фирмы</font>
</h2>
<hr color="#ff6b35" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// сортировка
$order = isset($_GET['order']) ? $_GET['order'] : 'contract_id';

switch ($order) {
    case 'number':
        $order_by = "c.contract_number";
        break;
    case 'amount_desc':
        $order_by = "c.total_amount desc";
        break;
    case 'amount_asc':
        $order_by = "c.total_amount asc";
        break;
    case 'contractor':
        $order_by = "cnt.name_contr";
        break;
    default:
        $order_by = "c.contract_id";
}

$result = mysqli_query($connect, "
    select 
        c.contract_id,
        c.contract_number,
        c.total_amount,
        cnt.name_contr
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    order by $order_by
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#ff6b35'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>№ договора</font></th>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "<th><font color='#ffffff'>подробнее</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['contract_id'] . "</td>";
    echo "<td>" . $row['contract_number'] . "</td>";
    echo "<td>" . $row['name_contr'] . "</td>";
    echo "<td>" . $row['total_amount'] . "</td>";
    echo "<td><a href='contract_detail.php?contract_id=" . $row['contract_id'] . "' target='_self'>подробнее</a></td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="contracts_page.php?order=contract_id" target='_self'>по id</a> |
<a href="contracts_page.php?order=number" target='_self'>по номеру</a> |
<a href="contracts_page.php?order=amount_desc" target='_self'>по сумме (↓)</a> |
<a href="contracts_page.php?order=amount_asc" target='_self'>по сумме (↑)</a> |
<a href="contracts_page.php?order=contractor" target='_self'>по контрагенту</a>
</p>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>