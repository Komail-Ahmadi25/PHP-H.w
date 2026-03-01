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
function update(string $name, string $desription, $id)
{
    $command = "UPDATE dpartement SET NAME='$name', DESCRIPTION='$desription' WHERE id='$id";
    $connect = dbConnection();
    if ($connect->query($command)) {
        header("location:index.php?message=Department Data Updated Successfully");
    } else {
        header("location:index.php?message=Something went wrong");
    }
}
function disValues($id)
{
    $command = "SELECT * FROM dpartement WHERE id = '$id'";
    $connect = dbConnection();
    $connect = $connect->query($command);
    return $result;
}
