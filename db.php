<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "taskflow"
);

if(!$conn){
    die("Database Connection Failed");
}

?>