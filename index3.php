<?php
session_start();
if(isset($_SESSION['run']) && isset($_SESSION['oh'])){
	$con = mysqli_connect("localhost","root","","project");
	if(isset($_POST['upload'])){

		$target=basename($_FILES["file"]["name"]);
		$id = $_POST['id'];
		$name = $_POST['name'];
        $price = $_POST['price'];
		if(move_uploaded_file($_FILES["file"]["tmp_name"], $target)){
			$q = "insert into t1 values($id,'$name','$price','$target')";
		mysqli_query($con,$q) or die(mysqli_error($con));
			echo "<script>alert('Book has been sucessfully added into database')</script>";

		}else{
			echo "<script>alert('incorrect data')</script>";
		}
		
			
		
		
	}
else if(isset($_POST['home'])){
header("Location: admin.php");
}

}
else{
	header('Location: login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="maybe.css">
</head>
<body>
	
</body>
</html>


<div class="form-body">
        <div class="row">
            <div class="form-holder">
                <div class="form-content">
                    <div class="form-items">
                        <h3>Add books to your database!</h3>
                        <p>Fill in the data below.</p>
                        <form method="post" action="" enctype="multipart/form-data">

                            <div class="col-md-12">
                               <input class="form-control" type="text" name="id" placeholder="ID">
                            </div>

                            <div class="col-md-12">
                                <input class="form-control" type="text" name="name" placeholder="Book name">                    
</div>
                           
                          

                           <div class="col-md-12">
                              <input class="form-control" type="text" name="price" placeholder="Price of book">
                            
                           </div>
						   <br>
						   <input type="file" name="file"/>

				<br>
						   <input type="submit" name="upload" value="Add book into database">;

<br>
<input type="submit" name="home" value="Go back to home">
    
                              
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
