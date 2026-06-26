<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>

<html>
<head>
<title> товары и услуги </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">товары и услуги</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select * from products order by name_product");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#28a745'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>название</font></th>";
echo "<th><font color='#ffffff'>цена</font></th>";
echo "<th><font color='#ffffff'>ед. изм.</font></th>";
echo "<th><font color='#ffffff'>заказать</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['product_id'] . "</td>";
    echo "<td>" . $row['name_product'] . "</td>";
    echo "<td align='right'>" . number_format($row['price'], 0, ',', ' ') . " руб.</td>";
    echo "<td>" . $row['unit'] . "</td>";
    echo "<td><a href='product_order.php?product_id=" . $row['product_id'] . "' target='_self'>заказать</a></td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>