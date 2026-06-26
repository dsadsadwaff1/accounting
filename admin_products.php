<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['employee_id'])) {
    die("доступ запрещён");
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$res = mysqli_query($connect, "select is_admin from employees where employee_id = '" . $_SESSION['employee_id'] . "'");
$row = mysqli_fetch_assoc($res);
if ($row['is_admin'] != 1) {
    die("доступ запрещён");
}

if (isset($_POST['add_product'])) {
    $name = $_POST['name_product'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];
    mysqli_query($connect, "insert into products (name_product, price, unit) values ('$name', '$price', '$unit')");
    echo "<p align='center'><font color='green'>товар добавлен</font></p>";
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($connect, "update products set active = 0 where product_id = '$id'");
    echo "<p align='center'><font color='orange'>товар деактивирован</font></p>";
}

if (isset($_GET['activate'])) {
    $id = (int)$_GET['activate'];
    mysqli_query($connect, "update products set active = 1 where product_id = '$id'");
    echo "<p align='center'><font color='green'>товар активирован</font></p>";
}
?>

<html>
<head>
<title> управление товарами </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">управление товарами</font>
</h2>
<hr color="#28a745" size="2" width="80%">

<h3 align="center">добавить товар</h3>
<form method="post" align="center">
    <input name="name_product" placeholder="название" required>
    <input name="price" placeholder="цена" required>
    <input name="unit" placeholder="ед. изм." required>
    <input type="submit" name="add_product" value="добавить">
</form>

<hr color="#28a745" size="1" width="80%">

<?php
$result = mysqli_query($connect, "select * from products order by active desc, name_product");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#28a745'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>название</font></th>";
echo "<th><font color='#ffffff'>цена</font></th>";
echo "<th><font color='#ffffff'>ед. изм.</font></th>";
echo "<th><font color='#ffffff'>активен</font></th>";
echo "<th><font color='#ffffff'>действие</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['product_id'] . "</td>";
    echo "<td>" . $row['name_product'] . "</td>";
    echo "<td>" . $row['price'] . "</td>";
    echo "<td>" . $row['unit'] . "</td>";
    echo "<td>" . ($row['active'] ? '✅ да' : 'нет') . "</td>";
    echo "<td>";
    if ($row['active']) {
        echo "<a href='?delete=" . $row['product_id'] . "' onclick='return confirm(\"деактивировать товар?\")'>деактивировать</a>";
    } else {
        echo "<a href='?activate=" . $row['product_id'] . "'>активировать</a>";
    }
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="profile.php" target='_self'>назад в профиль</a> |
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>