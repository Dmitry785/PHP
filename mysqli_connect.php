<?php
    include("./env_loader.php");
    
    //loading .env file
    $host = $_ENV["HOSTNAME"];
    $user = $_ENV["USER"];
    $pass = $_ENV["PASSWORD"];
    $db_name = $_ENV["DB_NAME"];
    $port = $_ENV["PORT"];
    $charset = $_ENV["CHARSET"];

    //configuring mysql connection
    $mysqli = new mysqli($host, $user, $pass, $db_name, $port);
    $mysqli->set_charset($charset);
    $mysqli->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);

    if ($mysqli->connect_error) {
        die("Ошибка подключения: " . $mysqli->connect_error);
    };
    echo "Подключение успешно <br>";

    function Execute(mysqli $db, string $query_string){
        return $db->query($query_string);
    }

    function ExecuteWithParams(mysqli $db, string $query_string, string $param_types, ...$bind_param){
        try{
            $stmt = $db->prepare($query_string);
            $stmt->bind_param($param_types, ...$bind_param);
            $stmt->execute();
            return $stmt->get_result();
        }
        catch(Exception $err){
            return null;
        }
    }
?>