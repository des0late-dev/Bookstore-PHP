<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="tests.css">

    <title>Document</title>
</head>
<body>
    
<h1>All books list</h1>
<div class='container-fluid'>
   <?php
   $con= mysqli_connect('localhost','root','','images');
   $q="SELECT * FROM IMGS";
$r=mysqli_query($con,$q);
echo "<div class='row'>";

	while($row = mysqli_fetch_array($r)){
		echo "<div class='col-md-4'>";
		echo "<img src='$row[2]'>";
        echo "<p>$row[1]</p>";
        echo "<button>Add to cart</button>";
		echo "</div>";			
	}

  
 echo "</div>";
 echo "</div>";

   ?>
</div>

</body>
</html>