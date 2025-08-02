<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$con=mysqli_connect('localhost','root','','images');
$q="select * from imgs";
$r=mysqli_query($con,$q);
while($row=mysqli_fetch_array($r)){
    echo "$row[0]";
    echo "$row[1]";
    echo "<img src='$row[2]'/";
}

?>
</body>
</html>
<?php
