<?php
session_start();
if(isset($_SESSION['run']) && isset($_SESSION['oh'])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/all.min.css">
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="stylz.css">


</head>
<body>
	


	<div class="hero-area hero-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 offset-lg-2 text-center">
					<div class="hero-text">
						<div class="hero-text-tablecell">
							<p class="subtitle">E-Library</p>
							<h1>Knowledge is power!</h1>
							<div class="hero-btns">
								<a href="cart.php" class="boxed-btn">Library</a>
								<a href="logout.php" class="bordered-btn">Logout</a>
                                <a href="index3.php" class="bordered-btn">Add book to store</a>
                                <a href="ok1.php" class="bordered-btn">Show users data</a>
                                <a href="ok2.php" class="bordered-btn">Show own purchases</a>

							</div>

						</div>
					</div>
					<h4 style="color:whitesmoke;">MOST POPULAR BOOKS</h4>

				</div>
			</div>

		</div>

	</div>

	<div class="container-fluid ok-ic" style="float:left;" >
		<p style="text-align: center; font-style:italic; color:whitesmoke;"> </p>
    <?php

$con=mysqli_connect('localhost','root','','project');

$q="select * from t2";
echo "<div class='row'>";
$r=mysqli_query($con,$q);
while($row=mysqli_fetch_array($r)){

   echo "<div class='col-md-2'>";
   
    echo "<img src='$row[3]'";
    echo "<div class='row'>";
    echo "</div>";

}
}
else{
    
        echo "<script>alert('Please login first')</script>";
        echo "<script>window.location.href = 'login.php';</script>";
    
}

?>

</div>
	