<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

$contract_id = $_POST['contract_id'];
$product_id = $_POST['product_id'];
$price = (float)$_POST['price'];
$quantity = (int)$_POST['quantity'];

if ($quantity <= 0) {
    echo "<p align='center'><font color='red'>количество должно быть больше 0</font></p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    exit;
}

$amount = $price * $quantity;

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$check = mysqli_query($connect, "
    select c.contract_number, cnt.name_contr 
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    where c.contract_id = '$contract_id' and c.employee_id = '" . $_SESSION['employee_id'] . "'
");
if (mysqli_num_rows($check) == 0) {
    echo "<p align='center'><font color='red'>доступ запрещён! этот договор не ваш</font></p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}
$contract_data = mysqli_fetch_assoc($check);
$contract_number = $contract_data['contract_number'];
$contractor_name = $contract_data['name_contr'];

$res = mysqli_query($connect, "
    select max(invoice_id) as max_id from invoices where contract_id = '$contract_id'
");
$row = mysqli_fetch_assoc($res);
$num = ($row['max_id'] ?? 0) + 1;

$invoice_number = 'С-' . date('Y') . '-' . str_pad($contract_id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($num, 2, '0', STR_PAD_LEFT);
$query = "insert into invoices (contract_id, product_id, invoice_number, payment_status) 
          values ('$contract_id', '$product_id', '$invoice_number', 'unpaid')";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p align='center'><font color='red'>ошибка при создании счёта: " . mysqli_error($connect) . "</font></p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$invoice_id = mysqli_insert_id($connect);

mysqli_close($connect);
?>

<html>
<head>
<title> счёт создан </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">счёт создан</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<p align="center"><font color='green' size='5'><b>счёт-фактура успешно создан!</b></font></p>

<table border='1' align='center' cellpadding='8'>
<tr><td><b>договор:</b></td><td><?php echo $contract_number . ' (' . $contractor_name . ')'; ?></td></tr>
<tr><td><b>счёт:</b></td><td><?php echo $invoice_number; ?></td></tr>
<tr><td><b>количество:</b></td><td><?php echo $quantity; ?></td></tr>
<tr><td><b>сумма:</b></td><td><?php echo number_format($amount, 0, ',', ' ') . ' руб.'; ?></td></tr>
<tr><td><b>статус:</b></td><td>не оплачен</td></tr>
</table>

<p align="center">
<a href="contract_detail.php?contract_id=<?php echo $contract_id; ?>" target='_self'>подробнее о договоре</a> |
<a href="contracts_page.php" target='_self'>все договоры</a> |
<a href="products_page.php" target='_self'>к товарам</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>