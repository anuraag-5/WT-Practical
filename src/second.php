<?php
  session_start(); 
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $_SESSION['e_no'] = $_POST['e_no'];
    $_SESSION['e_name'] = $_POST['e_name'];
    $_SESSION['address'] = $_POST['address'];
  }
?>

<html>
    <body>
        <form action="third.php" method="post">
          Basic: <input type="number" name="basic" step="0.01" required><br><br>
          DA: <input type="number" name="da" step="0.01" value="0"><br><br>
          HRA: <input type="number" name="hra" step="0.01" value="0"><br><br>

          <input type="submit" value="Goto 3rd Page">
        </form>
    </body>
</html>