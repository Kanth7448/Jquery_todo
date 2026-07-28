<?php

include "db.php";

$task = $_POST['task'];

$sql = "INSERT INTO tasks (task)
        VALUES ('$task')";

if (mysqli_query($conn, $sql)) {

    echo "Task inserted successfully";

} else {

    echo "Error: " . mysqli_error($conn);

}

?>