<?php

$conn = mysqli_connect("localhost", "root", "", "todo");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


?>