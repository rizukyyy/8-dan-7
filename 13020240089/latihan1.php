<?php
    $servername = "localhost";
    $username = "root";
    $pasword = "";

    $koneksi = mysqli_connect($servername,$username,$pasword);

    if(!$koneksi){
        die("koneksi gagal : " .mysqli_connect_error());
    }
    echo "koneksi sukses";

?>
