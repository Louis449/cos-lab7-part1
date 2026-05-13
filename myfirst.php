<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My First PHP</title>
</head>
<body>
    <?php
        $marks = array(85,85,95);
        $marks[2] = 90;
        $ave = ($marks[0] + $marks[1] + $marks[2]) / 3;

        if ($ave >= 50) {
            $status = "Passed";
        }
        else {
            $status = "Failed";
        }
        echo "<p>The average score is $ave. You $status.</p>"
    ?>
</body>
</html>