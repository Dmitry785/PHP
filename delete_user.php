<?php
    include("./pdo_connect.php");
    if($_SERVER["REQUEST_METHOD"] != "DELETE")
    {
        http_response_code(404);
        die();
    }
    
    $uri = explode("/", $_SERVER["REQUEST_URI"]);
    $user_id = $uri[2];
    
    ExecuteWithParams($DBH, "DELETE FROM students WHERE id = ?", array($user_id));
?>