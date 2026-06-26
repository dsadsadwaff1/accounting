<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

$invoice_id = $_POST['invoice_id'];
$contract_id = $_POST['contract_id'];
$amount = $_POST['amount'];
$contract_number = $_POST['contract_number'];
$invoice_number = $_POST['invoice_number'];
$contractor_name = $_POST['contractor_name'];

$employee_id = $_SESSION['employee_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// проверка, что счёт ещё не оплачен
$check = mysqli_query($connect, "
    select payment_status from invoices 
    where invoice_id = '$invoice_id' and contract_id = '$contract_id'
");
$row = mysqli_fetch_assoc($check);

if ($row['payment_status'] == 'paid') {
    echo "<p align='center'><font color='red'>этот счёт уже оплачен</font></p>";
    echo "<p align='center'><a href='contract_detail.php?contract_id=" . $contract_id . "' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

// добавляем платёж
$query = "insert into payments (invoice_id, payment_date, amount) 
          values ('$invoice_id', curdate(), '$amount')";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p align='center'><font color='red'>ошибка при оплате: " . mysqli_error($connect) . "</font></p>";
    echo "<p align='center'><a href='contract_detail.php?contract_id=" . $contract_id . "' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

// обновляем статус счёта
$update = mysqli_query($connect, "update invoices set payment_status = 'paid' where invoice_id = '$invoice_id'");

mysqli_close($connect);
?>

<html>
<head>
<title> оплата счёта </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">оплата счёта</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<p align="center"><font color='green' size='5'><b>счёт успешно оплачен!</b></font></p>

<table border='1' align='center' cellpadding='8'>
<tr><td><b>договор:</b></td><td><?php echo $contract_number; ?></td></tr>
<tr><td><b>контрагент:</b></td><td><?php echo $contractor_name; ?></td></tr>
<tr><td><b>счёт:</b></td><td><?php echo $invoice_number; ?></td></tr>
<tr><td><b>сумма:</b></td><td><?php echo number_format($amount, 0, ',', ' ') . ' руб.'; ?></td></tr>
<tr><td><b>дата оплаты:</b></td><td><?php echo date('d.m.Y'); ?></td></tr>
<tr><td><b>статус:</b></td><td><font color='green'><b>оплачен</b></font></td></tr>
</table>

<br>

<p align="center">
<a href="contract_detail.php?contract_id=<?php echo $contract_id; ?>" target='_self'>вернуться к договору</a> |
<a href="contracts_page.php" target='_self'>все договоры</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>