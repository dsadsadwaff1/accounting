<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$product_id = $_GET['product_id'];

if (empty($product_id)) {
    echo "<p align='center'>товар не найден</p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    exit;
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select * from products where product_id = '$product_id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<p align='center'>товар не найден</p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

// ищем договор, в котором уже есть этот товар
$contract_id = null;
$contract_number = null;
$contractor_name = null;

if (isset($_SESSION['employee_id'])) {
    $employee_id = $_SESSION['employee_id'];
    $res = mysqli_query($connect, "
        select 
            c.contract_id,
            c.contract_number,
            cnt.name_contr
        from contracts c
        join contractors cnt on c.contractor_id = cnt.contractor_id
        join invoices i on c.contract_id = i.contract_id
        where c.employee_id = '$employee_id' and i.product_id = '$product_id'
        limit 1
    ");
    $c = mysqli_fetch_assoc($res);
    if ($c) {
        $contract_id = $c['contract_id'];
        $contract_number = $c['contract_number'];
        $contractor_name = $c['name_contr'];
    }
}

mysqli_close($connect);
?>

<html>
<head>
<title> заказ товара </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">оформление заказа</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<table border='1' align='center' cellpadding='8'>
<tr><td><b>название:</b></td><td><?php echo $row['name_product']; ?></td></tr>
<tr><td><b>цена:</b></td><td><?php echo number_format($row['price'], 0, ',', ' ') . ' руб.'; ?></td></tr>
<tr><td><b>ед. изм.:</b></td><td><?php echo $row['unit']; ?></td></tr>
</table>

<br>

<?php if (!isset($_SESSION['employee_id'])): ?>
    <p align="center"><font color='red'><b>для оформления заказа необходимо авторизоваться</b></font></p>
    <p align="center"><a href="login_page.php" target='_self'>войти</a></p>
<?php elseif (!$contract_id): ?>
    <p align="center"><font color='red'><b>у вас нет договора на этот товар</b></font></p>
    <p align="center"><a href="products_page.php" target='_self'>назад</a></p>
<?php else: ?>

<h3 align="center">договор: <?php echo $contract_number . ' (' . $contractor_name . ')'; ?></h3>

<form action="add_invoice.php" method="post" target="_self">

<table align="center" border="1">
<tr>
<td>количество:</td>
<td><input name="quantity" type="text" value="1"></td>
</tr>
<tr>
<td colspan="2" align="center">
<input type="hidden" name="contract_id" value="<?php echo $contract_id; ?>">
<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
<input type="submit" value="оформить счёт">
</td>
</tr>
</table>

</form>

<?php endif; ?>

<p align="center">
<a href="products_page.php" target='_self'>назад к товарам</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>