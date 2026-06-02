<?php

    try {
        $dbhost = 'localhost';
        $dbname = 'company_db';
        $dbuser = 'root';
        $dbpass = '';

        $pdo = new PDO(
            "mysql:host=$dbhost;dbname=$dbname", 
            $dbuser, 
            $dbpass
        );
    }
    catch (PDOException $e) {
        die("Error: " . $e -> getMessage());
    }

?>