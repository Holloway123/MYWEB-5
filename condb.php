<?php
    $serverneme = "localhost" ;
    $name = "root" ;
    $password = "" ;
    $dbname = "mydb5" ;

    $conn = mysqli_connect($serverneme, $name, $password, $dbname) ;

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error()) ;
    }
        // echo "Connection successfully" ;
?>
