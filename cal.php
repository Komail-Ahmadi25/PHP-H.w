<?php
if (isset($_POST['number1'])) {
    $num1 = $_POST['number1'];
    $operator = $_POST['operator'];
    $num2 = $_POST['number2'];
    $result;
    switch ($operator) {
        case 'plus':
            $result = $num1 + $num2;
            break;
        case 'minus':
            $result = $num1 - $num2;
            break;
        case 'multiply':
            $result = $num1 * $num2;
            break;
        default:
            $result = $num1 / $num2;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        div {
            width: 70%;
            border: 1px solid black;
            border-radius: 12px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }

        input,
        select {
            height: 30px;
            width: 100%;
            font-weight: 900;
            font-size: 20px;
        }

        input:focus {
            outline: none;
        }

        button {
            padding: 12px 0;
            border-radius: 9px;
            background-color: blue;
            color: white;
            border: none;
            font-weight: 900;
            font-size: 25px;
        }
    </style>
</head>

<body>
    <div>
        <h1>Calculator</h1>
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
            <input type="number" name="number1">
            <select name="operator">    
                <option value="plus">+</option>
                <option value="minus">−</option>
                <option value="multiply">×</option>
                <option value="divide">÷</option>
            </select>
            <input type="number" name="number2">
            <button type="submit">=</button>
        </form>
        <p><?php echo $result ?></p>
    </div>
</body>

</html>
<!-- H.W 
 index.php
 home.php
-->