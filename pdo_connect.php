<?php
    include("./env_loader.php");
    
    //loading .env file
    $host = $_ENV["HOSTNAME"];
    $user = $_ENV["USER"];
    $pass = $_ENV["PASSWORD"];
    $db_name = $_ENV["DB_NAME"];
    $port = $_ENV["PORT"];
    $charset = $_ENV["CHARSET"];

    try{
        $DBH = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=$charset", $user, $pass, [
            PDO::ATTR_ERRMODE               => PDO::ERRMODE_SILENT,
            PDO::ATTR_DEFAULT_FETCH_MODE    => PDO::FETCH_ASSOC
        ]); 
    }
    catch(Exception){
        die("Не удалось подключиться к mysql");
    }

    function Execute(PDO $db, string $query_string){
        return $db->query($query_string);
    }

    function ExecuteWithParams(PDO $db, string $query_string, array $bind_params){
        try{
            $STH = $db->prepare($query_string);
            $STH->execute($bind_params);
            return $STH;
        }
        catch(Exception){
            return null;
        }
    }
?>