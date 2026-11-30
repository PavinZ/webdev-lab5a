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

        $w = 4;
        $h = 2;
        $area = calculateArea($w, $h);
    ?>
    <p><b>The area of a rectangle with a width of <?php echo $w; ?> and <?php echo $h; ?> is <?php echo $area; ?></b></p>
</body>
</html>