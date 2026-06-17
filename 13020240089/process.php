<?php
    if(isset($_POST['username']) && isset($_POST['password'])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        if($username == 'aldino' && $password == 'rahasia' ){
            header("location: home.php");
        }else{
            echo '<script>alert("username atau pasword salah")</script>';
            echo '<script>window.location.href = "index.php"</script>';
        }
    }else{
        echo "username atau pasword kosong";
    }

?>