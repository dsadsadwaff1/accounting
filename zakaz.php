<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$product_id = $_POST['product_id'];
$quantity = (int)$_POST['quantity'];

if ($quantity <= 0) {
    echo "<p align='center'><font color='red'>вы ничего не заказали!</font></p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    exit;
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select name_product, price from products where product_id = '$product_id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<p align='center'>товар не найден</p>";
    echo "<p align='center'><a href='products_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$name = $row['name_product'];
$price = $row['price'];
$total = $price * $quantity;

mysqli_close($connect);
?>

<html>
<head>
<title> подтверждение заказа </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">подтверждение заказа</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<table border='1' align='center' cellpadding='8'>
<tr><td><b>товар:</b></td><td><?php echo $name; ?></td></tr>
<tr><td><b>цена за ед.:</b></td><td><?php echo number_format($price, 0, ',', ' ') . ' руб.'; ?></td></tr>
<tr><td><b>количество:</b></td><td><?php echo $quantity; ?></td></tr>
<tr><td><b>общая стоимость:</b></td><td><font color='red'><b><?php echo number_format($total, 0, ',', ' ') . ' руб.'; ?></b></font></td></tr>
</table>

<br>

<?php if (isset($_SESSION['employee_id'])): ?>
    <p align="center">
    <a href="add_order.php?product_id=<?php echo $product_id; ?>&quantity=<?php echo $quantity; ?>&amount=<?php echo $total; ?>" target='_self'>
        <font size='4' color='#28a745'><b>подтвердить заказ</b></font>
    </a>
    </p>
<?php else: ?>
    <p align="center"><font color='red'><b>для оформления заказа необходимо авторизоваться</b></font></p>
    <p align="center"><a href="login_page.php" target='_self'>войти</a></p>
<?php endif; ?>

<p align="center">
<a href="product_order.php?product_id=<?php echo $product_id; ?>" target='_self'>назад</a> |
<a href="products_page.php" target='_self'>к товарам</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>