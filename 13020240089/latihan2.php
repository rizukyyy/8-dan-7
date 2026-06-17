<?php
    $servername = "localhost";
    $username = "root";
    $pasword = "";
    $dbname = "toko";

    $koneksi = new mysqli($servername,$username,$pasword,$dbname);

    if($koneksi->connect_error){
        die("koneksi gagal : " .$koneksi->connect_error);
    }

    $sql = "SELECT id_barang, nama_barang, tgl_masuk, harga FROM barang";

    $result = $koneksi->query($sql);
    if($result ->num_rows > 0){
        echo "<table border = 1 style = 'border-collapse : collapse;'> 
                    <tr>
                        <th> ID Barang </th>
                        <th> Nama Barang </th>
                        <th> tgl Masuk </th>
                        <th> Harga </th>
                    </tr>";
             

        while($row = $result ->fetch_assoc()){
            echo "<tr> 
                    <td>$row[id_barang]</td>
                    <td>$row[nama_barang]</td>
                    <td>$row[tgl_masuk]</td>
                    <td>$row[harga]</td>
                  </tr>";   
        }   

        echo "</table>";
    }else{
        echo " 0 hasil ";
    }

    $koneksi->close();

?>
