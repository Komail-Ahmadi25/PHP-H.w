<!-- $_SERVER, $_COOKIE, $_FILES, $_GET, $_POST, $_SESSION -->
<?php
// setcookie(name: 'username', value: 'aliahmadi', expires_or_options: time() + 3600, path: '/');
echo time();
echo "<br>" . "<hr>";
// =================================
if (isset($_COOKIE["username"])) {
    echo "Hi this is the info from cookie" . $_COOKIE["username"];
} else {
    echo "There is no cookei info";
}
// =================================
echo "<br>" . "<hr>";
echo $_SERVER["SERVER_NAME"];
// ==================================
echo "<br>" . "<hr>";
echo $_SERVER["REQUEST_METHOD"];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $passwrod = $_POST["password"];
    $image = $_FILES["image"];
    print_r(value: $image);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
        <input name="password" type="password" />
        <input type="file" name="image" accept="image/*">
        <button type=" submit">SEND</button>
    </form>
</body>

</html>