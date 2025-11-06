<?php
    define('DB_HOST', "myrpg-database.crsi8e48g29g.us-east-2.rds.amazonaws.com");
    define('DB_USER', "NasirGriffin");
    define('DB_PASSWORD', "SuperNovaEdge1998%");
    define('DB_NAME', "myrpg_database");
    define('DB_PORT', 3306);

    $connection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);

    if ($connection->connect_error) {
        echo "<script>console.log('" . $connection->connect_error . "')</script>";
        die($connection->connect_error);
    } else {
        echo "<script>console.log('Successful connection to " . DB_NAME . "')</script>";
    }
    ?>
    