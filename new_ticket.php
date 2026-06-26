<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён! <a href='login_page.php'>войти</a></p>";
    exit;
}

// функция для логов (если нет в functions.php)
function addLog($employee_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $connect = mysqli_connect('localhost', 'root', '', 'accounting');
    if ($connect) {
        $employee_id = (int)$employee_id;
        $action = mysqli_real_escape_string($connect, $action);
        $ip = mysqli_real_escape_string($connect, $ip);
        mysqli_query($connect, "INSERT INTO logs (employee_id, action, ip) VALUES ('$employee_id', '$action', '$ip')");
        mysqli_close($connect);
    }
}

if (isset($_POST['send'])) {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $employee_id = $_SESSION['employee_id'];
    
    if (empty($subject) || empty($message)) {
        $error = "заполните все поля";
    } else {
        $connect = mysqli_connect('localhost', 'root', '', 'accounting');
        $subject = mysqli_real_escape_string($connect, $subject);
        $message = mysqli_real_escape_string($connect, $message);
        $query = "INSERT INTO tickets (employee_id, subject, message) VALUES ('$employee_id', '$subject', '$message')";
        mysqli_query($connect, $query);
        mysqli_close($connect);
        
        addLog($employee_id, 'создал обращение: ' . $subject);
        
        header('Location: tickets_page.php');
        exit;
    }
}
?>

<html>
<head>
<title> новое обращение </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">новое обращение</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php if (isset($error)): ?>
    <p align="center"><font color="red"><?php echo $error; ?></font></p>
<?php endif; ?>

<form method="post" align="center">
    <table border="0" cellpadding="10">
        <tr>
            <td><b>тема:</b></td>
            <td><input name="subject" type="text" size="50" required></td>
        </tr>
        <tr>
            <td valign="top"><b>сообщение:</b></td>
            <td><textarea name="message" rows="8" cols="50" required></textarea></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="send" value="отправить">
                <a href="tickets_page.php">отмена</a>
            </td>
        </tr>
    </table>
</form>

<p align="center">
<a href="profile.php" target='_self'>в профиль</a> |
<a href="index_frame.html" target="_top">на главную</a>
</p>

</body>
</html>