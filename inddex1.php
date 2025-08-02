<?php
session_start();
if(isset($_SESSION['run'])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="stylz.css">
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<!-- fontawesome -->
	<link rel="stylesheet" href="assets/css/all.min.css">
	<!-- bootstrap -->
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<!-- owl carousel -->
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<!-- magnific popup -->
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<!-- animate css -->
	<link rel="stylesheet" href="assets/css/animate.css">
	<!-- mean menu css -->
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<!-- main style -->
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/responsive.css">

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
								<a href="ok2.php" class="bordered-btn">Ordered data</a>
								<a href="logout.php" class="bordered-btn">Logout</a>
							</div>

						</div>
					</div>
					<h4 style="color:whitesmoke;">MOST POPULAR BOOKS</h4>

				</div>
			</div>

		</div>

	</div>

	<div class="container-fluid" style="float:left;margin-top:1%;" >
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
	