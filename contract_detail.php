<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$contract_id = $_GET['contract_id'];

if (empty($contract_id)) {
    echo "<p align='center'>договор не найден</p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    exit;
}
?>

<html>
<head>
<title> подробно о договоре </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">подробно о договоре</font>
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
        cnt.name_contr,
        cnt.inn,
        cnt.legal_address,
        e.name_emp,
        e.position
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    join employees e on c.employee_id = e.employee_id
    where c.contract_id = '$contract_id'
");

$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<p align='center'>договор не найден</p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr><td><b>номер договора:</b></td><td>" . $row['contract_number'] . "</td></tr>";
echo "<tr><td><b>контрагент:</b></td><td>" . $row['name_contr'] . "</td></tr>";
echo "<tr><td><b>инн:</b></td><td>" . $row['inn'] . "</td></tr>";
echo "<tr><td><b>адрес:</b></td><td>" . $row['legal_address'] . "</td></tr>";
echo "<tr><td><b>менеджер:</b></td><td>" . $row['name_emp'] . " (" . $row['position'] . ")</td></tr>";
echo "<tr><td><b>сумма договора:</b></td><td>" . $row['total_amount'] . " руб.</td></tr>";
echo "</table>";

echo "<h3 align='center'>неоплаченные счета-фактуры</h3>";

$result = mysqli_query($connect, "
    select 
        i.invoice_id,
        i.invoice_number,
        i.amount,
        i.payment_status,
        p.name_product,
        p.price
    from invoices i
    join products p on i.product_id = p.product_id
    where i.contract_id = '$contract_id' and i.payment_status != 'paid'
");

if (mysqli_num_rows($result) == 0) {
    echo "<p align='center'><i>нет неоплаченных счетов</i></p>";
} else {
    echo "<table border='1' align='center' cellpadding='8'>";
    echo "<tr bgcolor='#28a745'>";
    echo "<th><font color='#ffffff'>№ счёта</font></th>";
    echo "<th><font color='#ffffff'>товар</font></th>";
    echo "<th><font color='#ffffff'>цена</font></th>";
    echo "<th><font color='#ffffff'>сумма</font></th>";
    echo "<th><font color='#ffffff'>статус</font></th>";
    echo "<th><font color='#ffffff'>оплатить</font></th>";
    echo "</tr>";

    while ($row2 = mysqli_fetch_assoc($result)) {
        $status_color = "#dc3545";
        if ($row2['payment_status'] == 'partial') {
            $status_color = "#ffc107";
        }
        
        echo "<tr bgcolor='#ffffff'>";
        echo "<td>" . $row2['invoice_number'] . "</td>";
        echo "<td>" . $row2['name_product'] . "</td>";
        echo "<td>" . $row2['price'] . "</td>";
        echo "<td>" . $row2['amount'] . "</td>";
        echo "<td><font color='" . $status_color . "'><b>" . $row2['payment_status'] . "</b></font></td>";
        echo "<td><a href='pay_invoice.php?invoice_id=" . $row2['invoice_id'] . "' target='_self'>оплатить</a></td>";
        echo "</tr>";
    }

    echo "</table>";
}

mysqli_close($connect);
?>

<p align="center">
<a href="contracts_page.php" target='_self'>назад к договорам</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>