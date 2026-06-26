<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён! войдите в систему</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    echo "<script>window.top.location.href='index_frame.html';</script>";
    exit;
}

$employee_id = $_SESSION['employee_id'];
?>

<html>
<head>
<title> личный кабинет </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">личный кабинет</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "select * from employees where employee_id = '$employee_id'");
$emp = mysqli_fetch_assoc($result);

if (!$emp) {
    echo "<p align='center'><font color='red'>сотрудник не найден!</font></p>";
    echo "<p align='center'><a href='general_pages.php' target='_self'>на главную</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<h3 align='center'>информация о сотруднике</h3>";
echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr><td><b>id:</b></td><td>" . $emp['employee_id'] . "</td></tr>";
echo "<tr><td><b>фио:</b></td><td>" . $emp['name_emp'] . "</td></tr>";
echo "<tr><td><b>должность:</b></td><td>" . $emp['position'] . "</td></tr>";
echo "<tr><td><b>зарплата:</b></td><td>" . number_format($emp['salary'], 0, ',', ' ') . " руб.</td></tr>";
echo "<tr><td><b>дата приёма:</b></td><td>" . $emp['hire_date'] . "</td></tr>";

$hire_date = new DateTime($emp['hire_date']);
$now = new DateTime();
$experience = $hire_date->diff($now);
echo "<tr><td><b>стаж работы:</b></td><td>" . $experience->y . " лет " . $experience->m . " месяцев " . $experience->d . " дней</td></tr>";
echo "</table>";

echo "<h3 align='center'>статистика</h3>";

$result = mysqli_query($connect, "select count(*) as count from contracts where employee_id = '$employee_id'");
$count_contracts = mysqli_fetch_assoc($result);

$result = mysqli_query($connect, "select sum(total_amount) as total from contracts where employee_id = '$employee_id'");
$total_contracts = mysqli_fetch_assoc($result);

$result = mysqli_query($connect, "select count(distinct contractor_id) as count from contracts where employee_id = '$employee_id'");
$count_contractors = mysqli_fetch_assoc($result);

$result = mysqli_query($connect, "
    select count(*) as count 
    from invoices i 
    join contracts c on i.contract_id = c.contract_id 
    where c.employee_id = '$employee_id'
");
$count_invoices = mysqli_fetch_assoc($result);

$result = mysqli_query($connect, "
    select count(*) as count 
    from payments p 
    join invoices i on p.invoice_id = i.invoice_id 
    join contracts c on i.contract_id = c.contract_id 
    where c.employee_id = '$employee_id'
");
$count_payments = mysqli_fetch_assoc($result);

$result = mysqli_query($connect, "
    select sum(p.amount) as total 
    from payments p 
    join invoices i on p.invoice_id = i.invoice_id 
    join contracts c on i.contract_id = c.contract_id 
    where c.employee_id = '$employee_id'
");
$total_payments = mysqli_fetch_assoc($result);

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>показатель</font></th>";
echo "<th><font color='#ffffff'>значение</font></th>";
echo "</tr>";
echo "<tr><td>количество договоров</td><td>" . ($count_contracts['count'] ?? 0) . "</td></tr>";
echo "<tr><td>общая сумма договоров</td><td>" . number_format($total_contracts['total'] ?? 0, 0, ',', ' ') . " руб.</td></tr>";
echo "<tr><td>количество контрагентов</td><td>" . ($count_contractors['count'] ?? 0) . "</td></tr>";
echo "<tr><td>количество счетов-фактур</td><td>" . ($count_invoices['count'] ?? 0) . "</td></tr>";
echo "<tr><td>количество платежей</td><td>" . ($count_payments['count'] ?? 0) . "</td></tr>";
echo "<tr><td>общая сумма платежей</td><td>" . number_format($total_payments['total'] ?? 0, 0, ',', ' ') . " руб.</td></tr>";
echo "</table>";

echo "<h3 align='center'>топ-3 контрагента по сумме договоров</h3>";

$result = mysqli_query($connect, "
    select 
        cnt.name_contr,
        sum(c.total_amount) as total
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    where c.employee_id = '$employee_id'
    group by cnt.contractor_id
    order by total desc
    limit 3
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>сумма договоров</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['name_contr'] . "</td>";
    echo "<td align='right'>" . number_format($row['total'], 0, ',', ' ') . " руб.</td>";
    echo "</tr>";
}

if (mysqli_num_rows($result) == 0) {
    echo "<tr><td colspan='2' align='center'>нет контрагентов</td></tr>";
}

echo "</table>";

echo "<h3 align='center'>последние 5 договоров</h3>";

$result = mysqli_query($connect, "
    select 
        c.contract_number,
        c.total_amount,
        cnt.name_contr
    from contracts c
    join contractors cnt on c.contractor_id = cnt.contractor_id
    where c.employee_id = '$employee_id'
    order by c.contract_id desc
    limit 5
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>№ договора</font></th>";
echo "<th><font color='#ffffff'>контрагент</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['contract_number'] . "</td>";
    echo "<td>" . $row['name_contr'] . "</td>";
    echo "<td align='right'>" . number_format($row['total_amount'], 0, ',', ' ') . " руб.</td>";
    echo "</tr>";
}

if (mysqli_num_rows($result) == 0) {
    echo "<tr><td colspan='3' align='center'>нет договоров</td></tr>";
}

echo "</table>";

echo "<h3 align='center'>платежи по договорам</h3>";

$result = mysqli_query($connect, "
    select 
        p.payment_id,
        p.payment_date,
        p.amount,
        i.invoice_number,
        c.contract_number
    from payments p
    join invoices i on p.invoice_id = i.invoice_id
    join contracts c on i.contract_id = c.contract_id
    where c.employee_id = '$employee_id'
    order by p.payment_date desc
");

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>№ платежа</font></th>";
echo "<th><font color='#ffffff'>дата</font></th>";
echo "<th><font color='#ffffff'>сумма</font></th>";
echo "<th><font color='#ffffff'>счёт</font></th>";
echo "<th><font color='#ffffff'>договор</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['payment_id'] . "</td>";
    echo "<td>" . $row['payment_date'] . "</td>";
    echo "<td align='right'>" . number_format($row['amount'], 0, ',', ' ') . " руб.</td>";
    echo "<td>" . $row['invoice_number'] . "</td>";
    echo "<td>" . $row['contract_number'] . "</td>";
    echo "</tr>";
}

if (mysqli_num_rows($result) == 0) {
    echo "<tr><td colspan='5' align='center'>нет платежей</td></tr>";
}

echo "</table>";

// ===== ПРОВЕРКА НА АДМИНА =====
$is_admin = 0;
$res = mysqli_query($connect, "select is_admin from employees where employee_id = '" . $_SESSION['employee_id'] . "'");
$admin_row = mysqli_fetch_assoc($res);
$is_admin = $admin_row['is_admin'] ?? 0;

mysqli_close($connect);
?>

<?php if ($is_admin): ?>
    <hr color="#ff0000" size="2" width="80%">
    <h3 align="center" style="color:red;">администрирование</h3>
    
    <p align="center">
        <a href="admin_moderators.php" target='_self'>управление модераторами</a> |
        <a href="admin_products.php" target='_self'>управление товарами</a> |
        <a href="admin_users.php" target='_self'>управление пользователями</a> |
        <a href="logs.php" target='_self'>логи системы</a>
    </p>
<?php endif; ?>

<p align="center">
<a href="profile.php?action=logout" target='_self'><font color='red'><b>выйти из аккаунта</b></font></a> |
<a href="general_pages.php" target='_self'>сотрудники</a> |
<a href="contracts_page.php" target='_self'>договоры</a> |
<a href="chat_page.php" target='_self'>чат</a>
</p>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>
<a href="new_ticket.php" target='_self'>создать обращение</a>
<a href="tickets_page.php" target='_self'>мои обращения</a>

</body>
</html>