<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

$invoice_id = $_GET['invoice_id'];

if (empty($invoice_id)) {
    echo "<p align='center'>счёт не найден</p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    exit;
}

$employee_id = $_SESSION['employee_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$check = mysqli_query($connect, "
    select 
        i.invoice_id,
        i.invoice_number,
        i.amount,
        i.payment_status,
        c.contract_id,
        c.contract_number,
        cnt.name_contr,
        p.name_product
    from invoices i
    join contracts c on i.contract_id = c.contract_id
    join contractors cnt on c.contractor_id = cnt.contractor_id
    join products p on i.product_id = p.product_id
    where i.invoice_id = '$invoice_id' and c.employee_id = '$employee_id'
");

if (mysqli_num_rows($check) == 0) {
    echo "<p align='center'><font color='red'>доступ запрещён!</font></p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$row = mysqli_fetch_assoc($check);

if ($row['payment_status'] == 'paid') {
    echo "<p align='center'><font color='red'>этот счёт уже оплачен</font></p>";
    echo "<p align='center'><a href='contract_detail.php?contract_id=" . $row['contract_id'] . "' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

mysqli_close($connect);
?>

<html>
<head>
<title> подтверждение оплаты </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">подтверждение оплаты</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<p align="center"><font color='red' size='4'><b>подтвердите оплату счёта</b></font></p>

<table border='1' align='center' cellpadding='8'>
<tr><td><b>договор:</b></td><td><?php echo $row['contract_number']; ?></td></tr>
<tr><td><b>контрагент:</b></td><td><?php echo $row['name_contr']; ?></td></tr>
<tr><td><b>счёт:</b></td><td><?php echo $row['invoice_number']; ?></td></tr>
<tr><td><b>товар:</b></td><td><?php echo $row['name_product']; ?></td></tr>
<tr><td><b>сумма к оплате:</b></td><td><font color='red'><b><?php echo number_format($row['amount'], 0, ',', ' ') . ' руб.'; ?></b></font></td></tr>
<tr><td><b>статус:</b></td><td><font color='#dc3545'><b><?php echo $row['payment_status']; ?></b></font></td></tr>
</table>

<br>

<table align="center" border="0">
<tr>
<td>
<form action="process_payment.php" method="post" target="_self">
    <input type="hidden" name="invoice_id" value="<?php echo $row['invoice_id']; ?>">
    <input type="hidden" name="contract_id" value="<?php echo $row['contract_id']; ?>">
    <input type="hidden" name="amount" value="<?php echo $row['amount']; ?>">
    <input type="hidden" name="contract_number" value="<?php echo $row['contract_number']; ?>">
    <input type="hidden" name="invoice_number" value="<?php echo $row['invoice_number']; ?>">
    <input type="hidden" name="contractor_name" value="<?php echo $row['name_contr']; ?>">
    <input type="submit" value="подтвердить оплату" style="background-color: #28a745; color: white; padding: 10px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
</form>
</td>
<td>
<form action="contract_detail.php" method="get" target="_self">
    <input type="hidden" name="contract_id" value="<?php echo $row['contract_id']; ?>">
    <input type="submit" value="отмена" style="background-color: #dc3545; color: white; padding: 10px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
</form>
</td>
</tr>
</table>

<br>

<p align="center">
<a href="contract_detail.php?contract_id=<?php echo $row['contract_id']; ?>" target='_self'>назад к договору</a> |
<a href="contracts_page.php" target='_self'>все договоры</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>