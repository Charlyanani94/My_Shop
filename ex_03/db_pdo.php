<?php

/*

You need to manage PDO exceptions. You will display the error content in the following way:
“PDO ERROR: <$error> storage in <error_log_file>\n”.
<error_log_file> is a constant called ERROR_LOG_FILE which will represent the path to your log file (it can
be whatever you want). You must write this error in the <error_log_file>.
Create a function that enables a connection to a MySQL database and returns the connection resource.
Prototype: mixed connect_db($host, $username, $passwd, $port, $db);
*/


define('ERROR_LOG_FILE', __DIR__ . '/errors.log');


function connect_db(string $host, string $username, string $passwd, int $port, string $db)
{

    if ($port < 1 || $port > 65535) {
        echo "!!!!!!!!Error : Le port doit être compris entre 1 et 65535\n";
        return false;
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8";

    try {
        $pdo = new PDO($dsn, $username, $passwd, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        return $pdo;

    } catch (PDOException $e) {
        $errorMessage = $e->getMessage();
        $logMessage = "PDO ERROR:" . $errorMessage . " storage in " . ERROR_LOG_FILE . "\n";


        error_log($logMessage, 3, ERROR_LOG_FILE);           


        echo $logMessage;

        return false;
    }
}


/*
$connected = connect_db('localhost', '', '**Akn', 8000, 'oding');
var_dump($connected);
*/