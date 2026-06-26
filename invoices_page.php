<?php
session_start();
?>

<html>
<head>
<title> счета </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">счета-фактуры</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// сортировка
$order = isset($_GET['order']) ? $_GET['order'] : 'invoice_id';

switch ($order) {
    case 'number':
        $order_by = "i.invoice_number";
        break;
    case 'amount_desc':
        $order_by = "i.amount desc";
        break;
    case 'amount_asc':
        $order_by = "i.amount asc";
        break;
    case 'status':
        $order_by = "i.payment_status";
        break;
    default:
        $order_by = "i.invoice_id";
}

$result = mysqli_query($connect, "
    select 
        i.invoice_id,
        i.invoice_number,
        c.contract_number,
        p.name_product,
        i.amount,
        i.payment_status
    from invoices i
    join contracts c on i.contract_id = c.contract_id
    join products p on i.product_id = p.product_id
    order by $order_by
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#28a745'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>№ счёта</font></th>";
echo "<th><font color='#ffffff'>договор</font></th>";
echo "<th><font color='#ffffff'>товар</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "<th><font color='#ffffff'>статус</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $status_color = "#28a745";
    if ($row['payment_status'] == 'unpaid') {
        $status_color = "#dc3545";
    } elseif ($row['payment_status'] == 'partial') {
        $status_color = "#ffc107";
    }
    
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['invoice_id'] . "</td>";
    echo "<td>" . $row['invoice_number'] . "</td>";
    echo "<td>" . $row['contract_number'] . "</td>";
    echo "<td>" . $row['name_product'] . "</td>";
    echo "<td>" . $row['amount'] . "</td>";
    echo "<td><font color='" . $status_color . "'><b>" . $row['payment_status'] . "</b></font></td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="invoices_page.php?order=invoice_id" target='_self'>по id</a> |
<a href="invoices_page.php?order=number" target='_self'>по номеру</a> |
<a href="invoices_page.php?order=amount_desc" target='_self'>по сумме (↓)</a> |
<a href="invoices_page.php?order=amount_asc" target='_self'>по сумме (↑)</a> |
<a href="invoices_page.php?order=status" target='_self'>по статусу</a>
</p>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>