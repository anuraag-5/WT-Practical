<?php
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $filename = $_POST['filename'];
    $choice = $_POST['choice'];

    switch($choice){
        case 'type':
            $type = filetype($filename);
            echo "<h3>" . htmlspecialchars($type) . "</h3>";
            echo "<br>";
            break;

        case 'size':
            $size = filesize($filename);
            $size = (float)$size;
            echo "<h3>" . htmlspecialchars($size) . "</h3>";
            echo "<br>";
            break;

        case 'lastaccess':
            $accesstime = fileatime($filename);
            echo "<h3>" . htmlspecialchars($accesstime) . "</h3>";
            echo "<br>";
            break;

        case 'delete':
            unlink($filename);
            break;
    }
  }
?>