<?php
session_start();
session_destroy();

echo "<p align='center'>вы вышли из системы</p>";
echo "<p align='center'><a href='login_page.php' target='_self'>войти снова</a></p>";
echo "<p align='center'><a href='index_frame.html' target='_top'>на главную (фреймы)</a></p>";
exit;
?>