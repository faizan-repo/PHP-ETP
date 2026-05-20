<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Factorial Program</h2>
    <form method="post">
        Enter Number:
        <input type="number" name="num">
        <input type="submit" name="submit" value="Find Factorial">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $num = $_POST['num'];
        $factorial = 1;
        for ($i = 1; $i <= $num; $i++) {
            $factorial *= $i;
        }
        echo "Factorial of " . $num . " is: " . $factorial;
    }
    ?>
</body>

</html>