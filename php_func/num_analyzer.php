<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number Analyzer</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php
    echo "<pre/>";

    $number = $_REQUEST["number"];
    $isPrime = ($number > 1);

    for ($i = 2; $i <= $number / 2; $i++) {
        if ($number % $i == 0) {
            $isPrime = false;
            break;
        }
    }
    echo $isPrime ? "$number is a prime number!" : "$number isn't a prime number!";
    ?>

    <h1>$number_</h1>
</body>

</html>