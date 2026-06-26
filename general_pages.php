<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<html>
<head>
<title> сотрудники </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">сотрудники предприятия</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<p align="center">
<a href="employee_statement.php" target="_blank">
    <font size="4" color="#2d6a9f"><b>скачать выписку по сотрудникам</b></font>
</a>
</p> 

<hr color="#ffd700" size="1" width="80%">

<h3 align="center">поиск сотрудников</h3>
<form method="get" action="general_pages.php" target="_self" align="center">
    <select name="search_field">
        <option value="name_emp" <?php if (isset($_GET['search_field']) && $_GET['search_field'] == 'name_emp') echo 'selected'; ?>>по фио</option>
        <option value="position" <?php if (isset($_GET['search_field']) && $_GET['search_field'] == 'position') echo 'selected'; ?>>по должности</option>
        <option value="salary" <?php if (isset($_GET['search_field']) && $_GET['search_field'] == 'salary') echo 'selected'; ?>>по зарплате</option>
    </select>
    <input type="text" name="search_term" placeholder="введите для поиска..." value="<?php echo isset($_GET['search_term']) ? $_GET['search_term'] : ''; ?>">
    <input type="submit" value="искать">
    <?php if (isset($_GET['search_term']) && $_GET['search_term'] != ''): ?>
        <a href="general_pages.php">сбросить</a>
    <?php endif; ?>
</form>

<hr color="#ffd700" size="1" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$search_field = isset($_GET['search_field']) ? $_GET['search_field'] : 'name_emp';
$search_term = isset($_GET['search_term']) ? trim($_GET['search_term']) : '';

$where = '';
if ($search_term != '') {
    if ($search_field == 'salary') {
        $where = "where $search_field = '$search_term'";
    } else {
        $where = "where $search_field like '%$search_term%'";
    }
}

$order = isset($_GET['order']) ? $_GET['order'] : 'employee_id';

switch ($order) {
    case 'salary_desc':
        $order_by = "salary desc";
        break;
    case 'salary_asc':
        $order_by = "salary asc";
        break;
    case 'name':
        $order_by = "name_emp";
        break;
    default:
        $order_by = "employee_id";
}

$query = "select * from employees $where order by $order_by";
$result = mysqli_query($connect, $query);

echo "<table border='1' align='center' cellpadding='8'>";
echo "<tr bgcolor='#2d6a9f'>";
echo "<th><font color='#ffffff'>id</font></th>";
echo "<th><font color='#ffffff'>фио</font></th>";
echo "<th><font color='#ffffff'>должность</font></th>";
echo "<th><font color='#ffffff'>зарплата</font></th>";
echo "<th><font color='#ffffff'>дата приёма</font></th>";
echo "<th><font color='#ffffff'>подробнее</font></th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr bgcolor='#ffffff'>";
    echo "<td>" . $row['employee_id'] . "</td>";
    echo "<td>" . $row['name_emp'] . "</td>";
    echo "<td>" . $row['position'] . "</td>";
    echo "<td>" . $row['salary'] . "</td>";
    echo "<td>" . $row['hire_date'] . "</td>";
    echo "<td><a href='employee_detail.php?employee_id=" . $row['employee_id'] . "' target='_self'>подробнее</a></td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($connect);
?>

<p align="center">
<a href="general_pages.php?order=employee_id" target='_self'>по id</a> |
<a href="general_pages.php?order=name" target='_self'>по фамилии</a> |
<a href="general_pages.php?order=salary_desc" target='_self'>по зарплате (↓)</a> |
<a href="general_pages.php?order=salary_asc" target='_self'>по зарплате (↑)</a>
</p>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>