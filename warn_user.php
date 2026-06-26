<?php
session_start();
if (!isset($_SESSION['employee_id']) || $_SESSION['is_moderator'] != 1) {
    die("доступ запрещён");
}

$user_id = $_GET['user_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

// увеличиваем счётчик предупреждений
mysqli_query($connect, "update employees set warnings = warnings + 1 where employee_id = '$user_id'");

// проверяем, не пора ли забанить
$result = mysqli_query($connect, "select warnings from employees where employee_id = '$user_id'");
$row = mysqli_fetch_assoc($result);

if ($row['warnings'] >= 3) {
    mysqli_query($connect, "update employees set status = 'banned' where employee_id = '$user_id'");
    $reason = 'бан за 3 предупреждения';
} else {
    $reason = 'предупреждение №' . $row['warnings'];
}

// логируем
mysqli_query($connect, "
    insert into moderator_actions (moderator_id, action_type, target_id, reason) 
    values ('" . $_SESSION['employee_id'] . "', 'warning', '$user_id', '$reason')
");

mysqli_close($connect);
header('Location: chat_page.php');
exit;
?>