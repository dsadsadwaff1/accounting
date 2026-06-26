<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<html>
<head>
<title> договоры </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">все договоры</font>
</h2>
<hr color="#ff6b35" size="2" width="80%">


<p align="center">
<a href="revenue_report.php" target="_blank">
    <font size="4" color="#28a745"><b>скачать отчёт о выручке</b></font>
</a>
</p> 

<hr color="#ff6b35" size="1" width="80%">


<h3 align="center">поиск договоров</h3>
<form method="get" action="contracts_page.php" target="_self" align="center">
    <select name="search_field">
        <option value="contract_number">по номеру</option>
        <option value="name_contr">по контрагенту</option>
        <option value="total_amount">по сумме</option>
    </select>
    <input type="text" name="search_term" placeholder="введите для поиска..." value="<?php echo isset($_GET['search_term']) ? $_GET['search_term'] : ''; ?>">
    <input type="submit" value="искать">
    <?php if (isset($_GET['search_term']) && $_GET['search_term'] != ''): ?>
        <a href="contracts_page.php">сбросить</a>
    <?php endif; ?>
</form>

<hr color="#ff6b35" size="1" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// ===== ПОИСК =====
$search_field = isset($_GET['search_field']) ? $_GET['search_field'] : 'contract_number';
$search_term = isset($_GET['search_term']) ? trim($_GET['search_term']) : '';

$where = '';
if ($search_term != '') {
    if ($search_field == 'name_contr') {
        $where = "where cnt.name_contr like '%$search_term%'";
    } elseif ($search_field == 'total_amount') {
        $where = "where c.total_amount = '$search_term'";
    } else {
        $where = "where c.contract_number like '%$search_term%'";
    }
}

// ===== СОРТИРОВКА =====
$order = isset($_GET['order']) ? $_GET['order'] : 'contract_id';

switch ($order) {
    case 'number':
        $order_by = "c.contract_number";
        break;
    case 'amount_desc':
        $order_by = "c.total_amount desc";
        break;
    case 'amount_asc':
        $order_by = "c.total_amount asc";
        break;
    case 'contractor':
        $order_by = "cnt.name_contr";
        break;
    default:
        $order_by = "c.contract_id";
}

$query = "
    select 
        c.contract_id,
        c.contract_number,
        c.total_amount,
        cnt.name_contr,
        e.name_emp as manager
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    join employees e on c.employee_id = e.employee_id
    $where
    order by $order_by
";
$result = mysqli_query($connect, $query);

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#ff6b35'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>№ договора</font></th>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>менеджер</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "<th><font color='#ffffff'>подробнее</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['contract_id'] . "</td>";
    echo "<td>" . $row['contract_number'] . "</td>";
    echo "<td>" . $row['name_contr'] . "</td>";
    echo "<td>" . $row['manager'] . "</td>";
    echo "<td>" . $row['total_amount'] . "</td>";
    echo "<td><a href='contract_detail.php?contract_id=" . $row['contract_id'] . "' target='_self'>подробнее</a></td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="contracts_page.php?order=contract_id" target='_self'>по id</a> |
<a href="contracts_page.php?order=number" target='_self'>по номеру</a> |
<a href="contracts_page.php?order=amount_desc" target='_self'>по сумме (↓)</a> |
<a href="contracts_page.php?order=amount_asc" target='_self'>по сумме (↑)</a> |
<a href="contracts_page.php?order=contractor" target='_self'>по контрагенту</a>
</p>

<?php if (isset($_SESSION['employee_id'])): ?>
    <hr color="#ff6b35" size="1" width="80%">
    <h3 align="center">добавить договор</h3>
    <form action="add_contract.php" method="post" target="_self">
    <table align="center" border="1">
    <tr>
        <td>контрагент:</td>
        <td>
        <select name="contractor_id">
        <?php
        $connect2 = mysqli_connect('localhost', 'root', '', 'accounting');
        $res = mysqli_query($connect2, "select contractor_id, name_contr from contractors");
        while ($c = mysqli_fetch_assoc($res)) {
            echo "<option value='" . $c['contractor_id'] . "'>" . $c['name_contr'] . "</option>";
        }
        mysqli_close($connect2);
        ?>
        </select>
        </td>
    </tr>
    <tr><td>номер договора:</td><td><input name="contract_number" type="text"></td></tr>
    <tr><td>сумма:</td><td><input name="total_amount" type="text"></td></tr>
    <tr><td colspan="2" align="center"><input type="submit" value="добавить"></td></tr>
    </table>
    </form>
<?php endif; ?>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>