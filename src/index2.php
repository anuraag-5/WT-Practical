<?php
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $c_name = $_POST['c_name'];

    $conn = pg_connect("host=db user=postgres password=postgres dbname=postgres");

    if(!$conn){
        echo "Error in connecting to DB";
        exit;
    }

    $query = "select * from student where s_id = (select s_id from s_c where c_id = (select c_id from competition where c_name='$c_name') and rank=1)";

    $res = pg_query($conn, $query);

    if(pg_num_rows($res) === 0) {
        echo "Failed Query";
        exit;
    } else {
        echo "<h2>Displaying Student Having 1st Rank in " . htmlspecialchars($c_name) . "</h2>";
        echo "<table border='1' cellpadding='6'><tr><th>Id</th><th>Name</th><th>Class</th></tr>";
        while($row = pg_fetch_assoc($res)){
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['s_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['s_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['class']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    pg_close($conn);
  }
?>