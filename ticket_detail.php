<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['employee_id'])) {
    echo "<p align='center'>доступ запрещён! <a href='login_page.php'>войти</a></p>";
    exit;
}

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

$ticket_id = (int)$_GET['ticket_id'];
$employee_id = $_SESSION['employee_id'];

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$res = mysqli_query($connect, "SELECT is_admin FROM employees WHERE employee_id = '$employee_id'");
$row = mysqli_fetch_assoc($res);
$is_admin = $row['is_admin'] ?? 0;

$query = "SELECT t.*, e.name_emp FROM tickets t 
          LEFT JOIN employees e ON t.employee_id = e.employee_id 
          WHERE t.ticket_id = '$ticket_id'";
$result = mysqli_query($connect, $query);
$ticket = mysqli_fetch_assoc($result);

if (!$ticket) {
    die("обращение не найдено");
}

if (!$is_admin && $ticket['employee_id'] != $employee_id) {
    die("доступ запрещён");
}

// ===== ОТВЕЧАТЬ МОГУТ ТОЛЬКО АДМИНЫ =====
if (isset($_POST['reply'])) {
    if (!$is_admin) {
        die("только администраторы могут отвечать на обращения");
    }
    $message = trim($_POST['message']);
    if (!empty($message)) {
        $message = mysqli_real_escape_string($connect, $message);
        $query = "INSERT INTO ticket_replies (ticket_id, employee_id, message) VALUES ('$ticket_id', '$employee_id', '$message')";
        mysqli_query($connect, $query);
        mysqli_query($connect, "UPDATE tickets SET status = 'in_progress' WHERE ticket_id = '$ticket_id'");
        addLog($employee_id, 'ответил на обращение #' . $ticket_id);
        header('Location: ticket_detail.php?ticket_id=' . $ticket_id);
        exit;
    }
}

if ($is_admin && isset($_POST['change_status'])) {
    $new_status = $_POST['new_status'];
    mysqli_query($connect, "UPDATE tickets SET status = '$new_status' WHERE ticket_id = '$ticket_id'");
    addLog($employee_id, 'изменил статус обращения #' . $ticket_id . ' на ' . $new_status);
    header('Location: ticket_detail.php?ticket_id=' . $ticket_id);
    exit;
}

$replies_result = mysqli_query($connect, "
    SELECT r.*, e.name_emp, e.is_admin 
    FROM ticket_replies r 
    LEFT JOIN employees e ON r.employee_id = e.employee_id 
    WHERE r.ticket_id = '$ticket_id' 
    ORDER BY r.created_at ASC
");
?>

<html>
<head>
<title> обращение #<?php echo $ticket_id; ?> </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">обращение #<?php echo $ticket_id; ?></font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<table border="1" align="center" cellpadding="8">
<tr><td><b>тема:</b></td><td><?php echo $ticket['subject']; ?></td></tr>
<tr><td><b>автор:</b></td><td><?php echo $ticket['name_emp']; ?></td></tr>
<tr><td><b>статус:</b></td><td><font color="<?php echo $ticket['status'] == 'closed' ? '#28a745' : ($ticket['status'] == 'in_progress' ? '#ffc107' : '#dc3545'); ?>"><b><?php echo $ticket['status']; ?></b></font></td></tr>
<tr><td><b>дата:</b></td><td><?php echo $ticket['created_at']; ?></td></tr>
<tr><td colspan="2"><b>сообщение:</b><br><?php echo nl2br($ticket['message']); ?></td></tr>
</table>

<br>

<h3 align="center">ответы</h3>

<?php
if (mysqli_num_rows($replies_result) == 0) {
    echo "<p align='center'><i>нет ответов</i></p>";
} else {
    echo "<table border='1' align='center' cellpadding='8'>";
    echo "<tr bgcolor='#2d6a9f'>";
    echo "<th><font color='#ffffff'>автор</font></th>";
    echo "<th><font color='#ffffff'>сообщение</font></th>";
    echo "<th><font color='#ffffff'>дата</font></th>";
    echo "</tr>";
    
    while ($r = mysqli_fetch_assoc($replies_result)) {
        $author = $r['name_emp'];
        if ($r['is_admin']) {
            $author .= ' (админ)';
        }
        echo "<tr bgcolor='#ffffff'>";
        echo "<td><b>" . $author . "</b></td>";
        echo "<td>" . nl2br($r['message']) . "</td>";
        echo "<td>" . $r['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>

<br>

<?php if ($is_admin): ?>
    <!-- ТОЛЬКО АДМИН МОЖЕТ ОТВЕЧАТЬ -->
    <h3 align="center">ответить на обращение</h3>
    <form method="post" align="center">
        <textarea name="message" rows="4" cols="50" required placeholder="ваш ответ..."></textarea><br>
        <input type="submit" name="reply" value="отправить ответ">
    </form>
    
    <hr color="#ffd700" size="1" width="80%">
    
    <h3 align="center">изменить статус</h3>
    <form method="post" align="center">
        <select name="new_status">
            <option value="open" <?php echo $ticket['status'] == 'open' ? 'selected' : ''; ?>>открыто</option>
            <option value="in_progress" <?php echo $ticket['status'] == 'in_progress' ? 'selected' : ''; ?>>в работе</option>
            <option value="closed" <?php echo $ticket['status'] == 'closed' ? 'selected' : ''; ?>>закрыто</option>
        </select>
        <input type="submit" name="change_status" value="изменить статус">
    </form>
<?php else: ?>
    <!-- ОБЫЧНЫЙ ПОЛЬЗОВАТЕЛЬ ВИДИТ ТОЛЬКО СООБЩЕНИЕ -->
    <p align="center"><i>вы не можете отвечать на обращения</i></p>
<?php endif; ?>

<p align="center">
<a href="tickets_page.php" target='_self'>к обращениям</a> |
<a href="profile.php" target='_self'>в профиль</a> |
<a href="index_frame.html" target="_top">на главную</a>
</p>

</body>
</html>