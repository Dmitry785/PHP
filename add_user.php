<?php
    include("./mysqli_connect.php");

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        if (empty($_POST["name"]) || empty($_POST["age"]) || empty($_POST["group"])){
            echo "Пустые данные";
            die();
        }
        $name = $_POST["name"];
        $age = $_POST["age"];
        $group_name = $_POST["group"];
        $group_id_result = ExecuteWithParams($mysqli, "SELECT id FROM `groups` WHERE name = ?", "s", $group_name);
        if($group_id_result && $group_id = $group_id_result->fetch_assoc()){
            $group_id = $group_id["id"];
            echo "Добавляем user";
            ExecuteWithParams($mysqli, 
            "INSERT INTO students (name, age, group_id) 
            VALUE (?, ?, ?)", "sii", $name, $age, $group_id);
        }
        else
        {
            echo "Добавляем group";
            ExecuteWithParams($mysqli, "INSERT INTO `groups` (name) VALUE (?)", "s", $group_name);
            if ($mysqli->insert_id < 0 )
            {
                echo "Не удалось добавить группу";
                die();
            }
            ExecuteWithParams($mysqli, 
            "INSERT INTO students (name, age, group_id) 
            VALUE (?, ?, ?)", "sii", $name, $age, $mysqli->insert_id);
        }
    }
?>