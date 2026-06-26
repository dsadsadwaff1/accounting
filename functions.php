<?php
// functions.php

function addLog($employee_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $connect = mysqli_connect('localhost', 'root', '', 'accounting');
    
    if (!$connect) {
        return false;
    }
    
    $employee_id = (int)$employee_id;
    $action = mysqli_real_escape_string($connect, $action);
    $ip = mysqli_real_escape_string($connect, $ip);
    
    $query = "insert into logs (employee_id, action, ip) 
              values ('$employee_id', '$action', '$ip')";
    
    $result = mysqli_query($connect, $query);
    mysqli_close($connect);
    
    return $result;
}
?>