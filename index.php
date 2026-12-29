<?php

session_start();
if(empty($_SESSION['id'])){
    header('location:auth/login.php');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
   

    <?php
    if($_SESSION['level'] == 'petugas'){
        header('location:pages/buku.php');
    }
    
    elseif($_SESSION['level'] == 'pengunjung'){
        header('location:pages/pengunjung.php');
    }
    
    ?>

    
    
    

</body>
</html>