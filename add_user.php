<?php
    include("./pdo_connect.php");

    if($_SERVER["REQUEST_METHOD"] != "POST")
    {
        http_response_code(404);
        die();
    }
    if (empty($_POST["name"]) || empty($_POST["age"]) || empty($_POST["group"])){
        http_response_code(400);
        echo "Пустые данные";
        die();
    }
    $name = $_POST["name"];
    $age = $_POST["age"];
    $group_name = $_POST["group"];
    $group_id_result = ExecuteWithParams($DBH, "SELECT id FROM `groups` WHERE name = ?", array($group_name));
    if($group_id = $group_id_result->fetch()){
        $group_id = $group_id["id"];
        ExecuteWithParams($DBH, 
        "INSERT INTO students (name, age, group_id) 
        VALUE (?, ?, ?)", array($name, $age, $group_id));
    }
    else
    {
        ExecuteWithParams($DBH, "INSERT INTO `groups` (name) VALUE (?)", array($group_name));
        if ($DBH->lastInsertId() < 0 )
        {
            http_response_code(400);
            echo "Не удалось добавить группу";
            die();
        }
        ExecuteWithParams($DBH, 
        "INSERT INTO students (name, age, group_id) 
        VALUE (?, ?, ?)", array($name, $age, $DBH->lastInsertId()));
    }
?>