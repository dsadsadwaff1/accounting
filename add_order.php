<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

$product_id = $_GET['product_id'];
$quantity = (int)$_GET['quantity'];
$amount = (float)$_GET['amount'];
$employee_id = $_SESSION['employee_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// получаем номер последнего договора
$result = mysqli_query($connect, "select max(contract_id) as max_id from contracts");
$row = mysqli_fetch_assoc($result);
$new_contract_id = ($row['max_id'] ?? 0) + 1;

// добавляем договор
$contract_number = 'З-' . date('Y') . '-' . str_pad($new_contract_id, 3, '0', STR_PAD_LEFT);
$query1 = "insert into contracts (contractor_id, employee_id, contract_number, total_amount) 
           values (1, '$employee_id', '$contract_number', '$amount')";
$result1 = mysqli_query($connect, $query1);

if (!$result1) {
    echo "<p align='center'><font color='red'>ошибка при создании договора</font></p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$contract_id = mysqli_insert_id($connect);

// добавляем счёт-фактуру
$invoice_number = 'С-' . date('Y') . '-' . str_pad($contract_id, 3, '0', STR_PAD_LEFT);
$query2 = "insert into invoices (contract_id, product_id, invoice_number, payment_status) 
           values ('$contract_id', '$product_id', '$invoice_number', 'unpaid')";
$result2 = mysqli_query($connect, $query2);

if (!$result2) {
    echo "<p align='center'><font color='red'>ошибка при создании счёта</font></p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

mysqli_close($connect);
?>

<html>
<head>
<title> заказ оформлен </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">заказ оформлен</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<p align="center"><font color='green' size='5'><b>поздравляем! ваш заказ принят.</b></font></p>

<table border='1' align='center' cellpadding='8'>
<tr><td><b>договор:</b></td><td><?php echo $contract_number; ?></td></tr>
<tr><td><b>счёт:</b></td><td><?php echo $invoice_number; ?></td></tr>
<tr><td><b>сумма:</b></td><td><?php echo number_format($amount, 0, ',', ' ') . ' руб.'; ?></td></tr>
<tr><td><b>статус:</b></td><td>не оплачен</td></tr>
</table>

<p align="center">
<a href="contracts_page.php" target='_self'>посмотреть договоры</a> |
<a href="products_page.php" target='_self'>к товарам</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>