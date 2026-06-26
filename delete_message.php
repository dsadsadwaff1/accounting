<?php
session_start();
if (!isset($_SESSION['employee_id']) || $_SESSION['is_moderator'] != 1) {
    die("доступ запрещён");
}

$message_id = $_GET['message_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

// удаляем сообщение
mysqli_query($connect, "delete from chat_messages where message_id = '$message_id'");

// логируем действие
mysqli_query($connect, "
    insert into moderator_actions (moderator_id, action_type, target_id, reason) 
    values ('" . $_SESSION['employee_id'] . "', 'delete_message', '$message_id', 'удаление сообщения')
");

mysqli_close($connect);
header('Location: chat_page.php');
exit;
?>