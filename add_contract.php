<?php
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён!</p>";
    echo "<p align='center'><a href='login_page.php' target='_self'>войти</a></p>";
    exit;
}

$contractor_id = $_POST['contractor_id'];
$contract_number = trim($_POST['contract_number']);
$total_amount = trim($_POST['total_amount']);
$employee_id = $_SESSION['employee_id'];

if (empty($contract_number) || empty($total_amount)) {
    echo "<p align='center'><font color='red'>заполните все поля!</font></p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    exit;
}

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// проверка существования номера
$res = mysqli_query($connect, "select contract_id from contracts where contract_number = '$contract_number'");
if (mysqli_num_rows($res) > 0) {
    echo "<p align='center'><font color='red'>договор с таким номером уже существует!</font></p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

$query = "insert into contracts (contractor_id, employee_id, contract_number, total_amount) 
          values ('$contractor_id', '$employee_id', '$contract_number', '$total_amount')";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p align='center'><font color='red'>ошибка при добавлении: " . mysqli_error($connect) . "</font></p>";
    echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";
    mysqli_close($connect);
    exit;
}

echo "<p align='center'><font color='green' size='4'><b>договор добавлен!</b></font></p>";
echo "<p align='center'><a href='contracts_page.php' target='_self'>назад</a></p>";

mysqli_close($connect);
?>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>