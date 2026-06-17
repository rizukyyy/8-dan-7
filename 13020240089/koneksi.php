<?php
    $servername = "localhost";
    $username = "root";
    $pasword = "";
    $dbname = "akademik";

    $conn = new mysqli($servername,$username,$pasword,$dbname);

    if(!$conn){
        die("koneksi gagal : " .mysqli_connect_error());
    }
    
    $sql = "INSERT INTO mhs values (nim,nama,tgl_lahir)";

    if($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
    }


?>



