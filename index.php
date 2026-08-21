<?php
    include("./env_loader.php");
    
    $host = $_ENV["HOSTNAME"];
    $user = $_ENV["USER"];
    $pass = $_ENV["PASSWORD"];
    $db_name = $_ENV["DB_NAME"];
    $port = $_ENV["PORT"];
    $charset = $_ENV["CHARSET"];
    $mysqli = new mysqli($host, $user, $pass, $db_name, $port);
    $mysqli->set_charset($charset);
    $mysqli->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);

    if ($mysqli->connect_error) {
        die("Ошибка подключения: " . $mysqli->connect_error);
    };
    echo "Подключение успешно";
    ShowStudents($mysqli);
    function ShowStudents(mysqli $mysqli) {
        $stmt = $mysqli->prepare('SELECT * FROM students');

        $stmt->execute();
        $result = $stmt->get_result();
        
        $stmt->close();
    };
?>
