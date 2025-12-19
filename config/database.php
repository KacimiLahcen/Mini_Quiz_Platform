   
   
   <?php

    $host = "localhost";
    $db_name = "qodex";
    $username = "root";
    $password = ""; 

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$db_name;charset=utf8mb4",  // the charset so it can read arabic too ...
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // show an exception erreur if some problem happend in sql, without showing technique details
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // returns result as an associative array: $row[0] X  $row['email'] V
                PDO::ATTR_EMULATE_PREPARES => false,  // avoid sssql injection like(' OR 1=1 ), it handles emails... as daat not as acode sql
            ]
        );
    } catch (PDOException $e) {
        die("Database connection failed");
    }
