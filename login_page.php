<?php
session_start();
?>

<html>
<head>
<title> вход </title>
</head>
<body bgcolor="#f5f7fa" text="#1a3a5c" link="#2d6a9f" vlink="#1a3a5c">

<h2 align="center">
<font face="arial" color="#1a3a5c">вход в систему</font>
</h2>
<hr color="#ffd700" size="2" width="80%">

<?php
if (isset($_SESSION['employee_id'])) {
    echo "<p align='center'><b>вы уже вошли как " . $_SESSION['name_emp'] . "</b></p>";
    echo "<p align='center'><a href='general_pages.php' target='_self'>сотрудники</a></p>";
    echo "<p align='center'><a href='logout.php' target='_self'>выйти</a></p>";
} else {
?>

<form action="login.php" method="post" target="_self">

<table align="center" border="1">
<tr>
<td>логин:</td>
<td><input name="login" type="text"></td>
</tr>
<tr>
<td>пароль:</td>
<td><input name="password" type="password"></td>
</tr>
<tr>
<td colspan="2" align="center">
<input type="submit" value="войти">
</td>
</tr>
</table>

</form>

<p align="center">
<a href="registration.html" target="_self">регистрация</a>
</p>

<?php
}
?>

<p align="center">
<a href="index_frame.html" target="_top">на главную (фреймы)</a>
</p>

</body>
</html>