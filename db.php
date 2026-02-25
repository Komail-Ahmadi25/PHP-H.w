<?php
function dbConnection()
{
    $connect = new mysqli("localhost", "root", "", "my_db");
    return $connect;
}
function showDpartements()
{
    $connect = dbConnection();
    $command = "SELECT * FROM dpartement order by name desc";
    return $connect->query($command);
}
function insertDpartement(string $name, string $decription)
{
    $connect = dbConnection();
    $command = "INSERT INTO dpartement(name, description) VALUES('$name', '$decription')";
    $connect->query($command);
    header("location: index.php");
}
