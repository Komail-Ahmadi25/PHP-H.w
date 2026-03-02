<?php
if (isset($_GET["message"])) {
    $message = $_GET["message"];
    echo "<script> alert('$messag') <script>";
}
if (isset($_GET["toast"])) {
    $toast = $_GET["text"];
    echo "<script> alert('$toast') <script>";
}
include('db.php');
$result = showDpartements();
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>DESC</th>
                <th>Update</th>
            </tr>
            <?php while ($dep = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $dep["id"] ?></td>
                    <td><?php echo $dep["name"] ?></td>
                    <td><?php echo $dep["description"] ?></td>
                    <td><a href="update.php?id= <?php echo $dep["id"] ?> ">Update</a></td>
                    <a href="delete.php?id= <?php echo $dep["id"] ?> ">Delete</a>
                </tr>
            <?php } ?>
        </table> $name = $_POST["name"];
    </div>
</body>

</html>