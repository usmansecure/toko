<?php
  if (isset ($_GET["x"]) && $_GET['x']=="home"){
            
    $page = "home.php";
    include "main.php";

  }elseif ( isset ($_GET["x"]) && $_GET["x"]=="pesanan"){       

    $page = "pesanan.php";
    include "main.php";

  }elseif ( isset ($_GET["x"]) && $_GET["x"]=="stok"){       

    $page = "stok.php";
    include "main.php";


  }elseif ( isset ($_GET["x"]) && $_GET["x"]=="user"){       

    $page = "user.php";
    include "main.php";  

  }else{
      // href="home";
      $page = "home.php";
      include "main.php"; 
      
      
  } 
?>
