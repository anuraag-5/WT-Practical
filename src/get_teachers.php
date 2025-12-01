<?php
   if($_SERVER['REQUEST_METHOD'] === 'GET'){
     
    $conn = pg_connect("host=db user=postgres password=postgres dbname=postgres");
    $query = "SELECT * FROM Teacher";
    $res = pg_query($conn, $query);

    if(pg_num_rows($res) === 0){
        echo json_encode(["Error" => pg_last_error($conn)]);
    }

    $teachers = [];
    while($row = pg_fetch_assoc($res)){
        $teachers[] = $row;
    }

    echo json_encode($teachers);
   }
?>