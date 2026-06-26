<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<html>
<head>
<title> групповой чат </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">групповой чат</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

// проверяем, модератор ли пользователь
$is_moderator = 0;
if (isset($_SESSION['employee_id'])) {
    $res = mysqli_query($connect, "select is_moderator from employees where employee_id = '" . $_SESSION['employee_id'] . "'");
    $mod = mysqli_fetch_assoc($res);
    $is_moderator = $mod['is_moderator'] ?? 0;
}

// ===== ДОБАВЛЕНИЕ СООБЩЕНИЯ =====
if (isset($_SESSION['employee_id']) && isset($_POST['message']) && !empty(trim($_POST['message']))) {
    
    // проверка, не забанен ли пользователь
    $check = mysqli_query($connect, "select status from employees where employee_id = '" . $_SESSION['employee_id'] . "'");
    $status = mysqli_fetch_assoc($check);
    if ($status['status'] == 'banned') {
        echo "<p align='center'><font color='red'>вы забанены и не можете писать сообщения</font></p>";
    } else {
        $message = mysqli_real_escape_string($connect, trim($_POST['message']));
        $employee_id = $_SESSION['employee_id'];
        
        if (isset($_POST['parent_id']) && $_POST['parent_id'] != '') {
            $parent_id = (int)$_POST['parent_id'];
        } else {
            $parent_id = 'NULL';
        }
        
        if ($parent_id == 'NULL') {
            $query = "insert into chat_messages (employee_id, message) 
                      values ('$employee_id', '$message')";
        } else {
            $query = "insert into chat_messages (employee_id, message, parent_id) 
                      values ('$employee_id', '$message', '$parent_id')";
        }
        
        $result = mysqli_query($connect, $query);
        
        if (!$result) {
            echo "<p align='center'><font color='red'>ошибка при добавлении: " . mysqli_error($connect) . "</font></p>";
        } else {
            // логируем действие
            mysqli_query($connect, "insert into logs (employee_id, action, ip) 
                      values ('" . $_SESSION['employee_id'] . "', 'написал сообщение в чат', '" . $_SERVER['REMOTE_ADDR'] . "')");
            echo "<script>window.location.href='chat_page.php';</script>";
            exit;
        }
    }
}

// ===== ЛАЙК/ДИЗЛАЙК =====
if (isset($_SESSION['employee_id']) && isset($_GET['like']) && isset($_GET['message_id'])) {
    $message_id = (int)$_GET['message_id'];
    $like_type = $_GET['like'];
    $employee_id = $_SESSION['employee_id'];
    
    // проверка, не забанен ли пользователь
    $check = mysqli_query($connect, "select status from employees where employee_id = '$employee_id'");
    $status = mysqli_fetch_assoc($check);
    if ($status['status'] != 'banned') {
        $check = mysqli_query($connect, "select like_id from chat_likes 
                  where message_id = '$message_id' and employee_id = '$employee_id'");
        
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($connect, "insert into chat_likes (message_id, employee_id, like_type) 
                      values ('$message_id', '$employee_id', '$like_type')");
        } else {
            mysqli_query($connect, "update chat_likes set like_type = '$like_type' 
                      where message_id = '$message_id' and employee_id = '$employee_id'");
        }
    }
    
    echo "<script>window.location.href='chat_page.php';</script>";
    exit;
}

// ===== УДАЛЕНИЕ СООБЩЕНИЯ (ТОЛЬКО МОДЕРАТОР) =====
if ($is_moderator && isset($_GET['delete_message'])) {
    $message_id = (int)$_GET['delete_message'];
    
    // получаем автора сообщения для логирования
    $res = mysqli_query($connect, "select employee_id from chat_messages where message_id = '$message_id'");
    $row = mysqli_fetch_assoc($res);
    $author_id = $row['employee_id'];
    
    mysqli_query($connect, "delete from chat_messages where message_id = '$message_id'");
    
    // логируем действие модератора
    mysqli_query($connect, "
        insert into moderator_actions (moderator_id, action_type, target_id, reason) 
        values ('" . $_SESSION['employee_id'] . "', 'delete_message', '$message_id', 'удаление сообщения пользователя $author_id')
    ");
    
    mysqli_query($connect, "insert into logs (employee_id, action, ip) 
              values ('" . $_SESSION['employee_id'] . "', 'удалил сообщение #$message_id', '" . $_SERVER['REMOTE_ADDR'] . "')");
    
    echo "<script>window.location.href='chat_page.php';</script>";
    exit;
}

// ===== ПРЕДУПРЕЖДЕНИЕ (ТОЛЬКО МОДЕРАТОР) =====
if ($is_moderator && isset($_GET['warn_user'])) {
    $user_id = (int)$_GET['warn_user'];
    
    // увеличиваем счётчик предупреждений
    mysqli_query($connect, "update employees set warnings = warnings + 1 where employee_id = '$user_id'");
    
    // проверяем, не пора ли забанить
    $result = mysqli_query($connect, "select warnings, name_emp from employees where employee_id = '$user_id'");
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
    
    mysqli_query($connect, "insert into logs (employee_id, action, ip) 
              values ('" . $_SESSION['employee_id'] . "', 'выдал предупреждение пользователю " . $row['name_emp'] . "', '" . $_SERVER['REMOTE_ADDR'] . "')");
    
    echo "<script>window.location.href='chat_page.php';</script>";
    exit;
}

// ===== БАН (ТОЛЬКО МОДЕРАТОР) =====
if ($is_moderator && isset($_GET['ban_user'])) {
    $user_id = (int)$_GET['ban_user'];
    
    $result = mysqli_query($connect, "select name_emp from employees where employee_id = '$user_id'");
    $row = mysqli_fetch_assoc($result);
    
    mysqli_query($connect, "update employees set status = 'banned', warnings = warnings + 1 where employee_id = '$user_id'");
    
    mysqli_query($connect, "
        insert into moderator_actions (moderator_id, action_type, target_id, reason) 
        values ('" . $_SESSION['employee_id'] . "', 'ban', '$user_id', 'бан пользователя за нарушение')
    ");
    
    mysqli_query($connect, "insert into logs (employee_id, action, ip) 
              values ('" . $_SESSION['employee_id'] . "', 'забанил пользователя " . $row['name_emp'] . "', '" . $_SERVER['REMOTE_ADDR'] . "')");
    
    echo "<script>window.location.href='chat_page.php';</script>";
    exit;
}

// ===== ВЫВОД СООБЩЕНИЙ =====
function renderMessages($parent_id = null, $level = 0) {
    global $connect, $is_moderator;
    
    if ($parent_id === null) {
        $parent_where = "parent_id is null";
    } else {
        $parent_where = "parent_id = '$parent_id'";
    }
    
    $query = "select 
                m.message_id,
                m.message,
                m.created_at,
                e.employee_id as author_id,
                e.name_emp,
                e.status,
                e.warnings,
                (select count(*) from chat_likes where message_id = m.message_id and like_type = 'like') as likes,
                (select count(*) from chat_likes where message_id = m.message_id and like_type = 'dislike') as dislikes
              from chat_messages m
              join employees e on m.employee_id = e.employee_id
              where $parent_where
              order by m.created_at asc";
    
    $result = mysqli_query($connect, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $padding = $level * 30;
        $bgcolor = $level % 2 == 0 ? '#ffffff' : '#f0f4f8';
        $is_authorized = isset($_SESSION['employee_id']);
        
        // если автор забанен, показываем сообщение как удалённое
        if ($row['status'] == 'banned') {
            echo "<div style='margin-left: " . $padding . "px; background: #f0f0f0; padding: 10px; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px; color: #999;'>";
            echo "<i>сообщение удалено (пользователь забанен)</i>";
            echo "</div>";
            // всё равно проходим по ответам на это сообщение
            renderMessages($row['message_id'], $level + 1);
            continue;
        }
        
        echo "<div style='margin-left: " . $padding . "px; background: " . $bgcolor . "; padding: 10px; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px;'>";
        echo "<b>" . $row['name_emp'] . "</b> <small>(" . $row['created_at'] . ")</small>";
        
        // показываем статус пользователя (забанен или предупреждения)
        if ($row['warnings'] > 0) {
            echo " <small><font color='orange'>предупреждений: " . $row['warnings'] . "</font></small>";
        }
        if ($row['status'] == 'banned') {
            echo " <small><font color='red'><b>забанен</b></font></small>";
        }
        
        echo "<br>";
        echo nl2br(htmlspecialchars($row['message']));
        echo "<br>";
        
        echo "<small>";
        echo "👍 " . $row['likes'] . " ";
        echo "👎 " . $row['dislikes'] . " ";
        
        if ($is_authorized && $_SESSION['employee_id'] != $row['author_id']) {
            echo "| <a href='chat_page.php?like=like&message_id=" . $row['message_id'] . "'>👍</a> ";
            echo "<a href='chat_page.php?like=dislike&message_id=" . $row['message_id'] . "'>👎</a> ";
        }
        if ($is_authorized && $_SESSION['employee_id'] != $row['author_id']) {
            echo "| <a href='javascript:void(0)' onclick='showReply(" . $row['message_id'] . ")'>ответить</a>";
        }
        
        // кнопки модератора
        if ($is_moderator && $_SESSION['employee_id'] != $row['author_id']) {
            echo "| <a href='chat_page.php?delete_message=" . $row['message_id'] . "' onclick='return confirm(\"удалить сообщение пользователя " . $row['name_emp'] . "?\")'><font color='red'>удалить</font></a>";
            echo "| <a href='chat_page.php?warn_user=" . $row['author_id'] . "' onclick='return confirm(\"выдать предупреждение пользователю " . $row['name_emp'] . "?\")'><font color='orange'>предупредить</font></a>";
            echo "| <a href='chat_page.php?ban_user=" . $row['author_id'] . "' onclick='return confirm(\"забанить пользователя " . $row['name_emp'] . "?\")'><font color='red'><b>забанить</b></font></a>";
        }
        echo "</small>";
        
        if ($is_authorized && $_SESSION['employee_id'] != $row['author_id']) {
            echo "<div id='reply_" . $row['message_id'] . "' style='display:none; margin-top:10px;'>";
            echo "<form method='post' action='chat_page.php'>";
            echo "<input type='hidden' name='parent_id' value='" . $row['message_id'] . "'>";
            echo "<input type='text' name='message' placeholder='написать ответ...' style='width:70%;'>";
            echo "<input type='submit' value='ответить'>";
            echo "</form>";
            echo "</div>";
        }
        
        echo "</div>";
        
        renderMessages($row['message_id'], $level + 1);
    }
}
?>

<!-- форма для нового сообщения -->
<?php if (isset($_SESSION['employee_id'])): 
    // проверка, не забанен ли пользователь
    $check = mysqli_query($connect, "select status from employees where employee_id = '" . $_SESSION['employee_id'] . "'");
    $status = mysqli_fetch_assoc($check);
    if ($status['status'] != 'banned'): ?>
        <h3 align="center">написать сообщение</h3>
        <form method="post" action="chat_page.php" align="center">
            <input type="hidden" name="parent_id" value="">
            <input type="text" name="message" placeholder="ваше сообщение..." style="width:60%;">
            <input type="submit" value="отправить">
        </form>
        <hr color="#ffd700" size="2" width="80%">
    <?php else: ?>
        <p align="center"><font color='red'><b>вы забанены и не можете писать сообщения</b></font></p>
        <hr color="#ffd700" size="2" width="80%">
    <?php endif; ?>
<?php else: ?>
    <p align="center"><i>войдите, чтобы писать сообщения и комментировать</i></p>
    <hr color="#ffd700" size="2" width="80%">
<?php endif; ?>

<?php
// выводим все сообщения
echo "<h3 align='center'>сообщения чата</h3>";
renderMessages();
mysqli_close($connect);
?>

<script>
function showReply(id) {
    var el = document.getElementById('reply_' + id);
    if (el.style.display === 'none') {
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
    }
}
</script>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>