<?php
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    session_start();
    if(!isset($_SESSION['freq'])){
        $_SESSION['freq'] = 0;
    }
    $_SESSION['freq']++;
  }
?>

<html>
    <body>
        <h2><?php echo $_SESSION['freq']; ?></h2>
    </body>
</html>