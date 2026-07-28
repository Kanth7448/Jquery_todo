<?php

include "db.php";

$id = $_POST['id'];

$task = $_POST['task'];

$sql = "UPDATE tasks
        SET task = '$task'
        WHERE id = '$id'";

if (mysqli_query($conn, $sql)) {

    echo "Task updated successfully";

} else {

    echo "Error: " . mysqli_error($conn);

}

?>