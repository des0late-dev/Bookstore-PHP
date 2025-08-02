<?php
session_start();
if(isset($_SESSION['run'])){
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="stylz.css">
</head>
<body>
    <div class="container-fluid a1">
        <nav class="n1">
            <div class="d1">
            <ul>
                <li><a href="logout.php">Log out </a></li>
                <li><a href="cart.php">E-Library </a></li>
                
                
            </ul>
        </div>
        </nav>
        <img src="72347.jpg" class="img1" alt="">
        <div class="container-fluid">
            <p class="p1"> Dive into the world of books</p>
        </div>
<p class="p2" style="margin-left:50%;">
    MOST POPULAR
</p>
<?php

$con=mysqli_connect('localhost','root','','project');

$q="select * from t2";
echo "<div class='row'>";
$r=mysqli_query($con,$q);
while($row=mysqli_fetch_array($r)){

   echo "<div class='col-md-2'>";
   
    echo "<img src='$row[3]'";
    echo "<div class='row'>";
    echo "<a href=''> $row[1]</a>";
    echo "</div>";

}
}
else{

        echo "<script>alert('Please login first')</script>";
        echo "<script>window.location.href = 'login.php';</script>";
    
}

?>

 
</div>


</body>
</html>