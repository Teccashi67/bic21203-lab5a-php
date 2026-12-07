<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
        function calculateArea($width, $height) {
            return $width * $height;
        }

        $width = 6;
        $height = 4;
        $area = calculateArea($width, $height);

        echo "<strong>The area of a rectangle with a width of $width and $height is $area</strong>";
    ?>
</body>
</html>
