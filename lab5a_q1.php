<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "Pavinness A/L Murugaiah";
        $matric = "AI240000"; // Replace with your actual UTHM matric number
        $course = "Bachelor of Computer Science (Web Technology)";
        $year = "Year 2 / 3"; // Replace with your current year of study
        $address = "Hostel Bumbung Biru, Batu Pahat, Johor";
    ?>
    <table border="1" cellpadding="6">
        <tr><td>Name</td><td><?php echo $name; ?></td></tr>
        <tr><td>Matric number</td><td><?php echo $matric; ?></td></tr>
        <tr><td>Course</td><td><?php echo $course; ?></td></tr>
        <tr><td>Year of study</td><td><?php echo $year; ?></td></tr>
        <tr><td>Address</td><td><?php echo $address; ?></td></tr>
    </table>
</body>
</html>