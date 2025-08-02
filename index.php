<?php
$con=mysqli_connect('localhost','root','','images');
if(isset($_POST['upload'])){
    $target='images/'.basename($_FILES["f1"]["name"]);
    $name=$_POST['name'];
    $id=$_POST['ID'];

    move_uploaded_file($_FILES["f1"]["tmp_name"], $target);
    $q="INSERT INTO imgs VALUES ($id,'$name','$target')";
    mysqli_query($con,$q);

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data">
<input type="text" name="ID" placeholder="ID">
<input type="text" name="name" placeholder="Name">
<input type="file" name="f1" >
<input type="submit" name="upload" value="Add book">
</form>
</body>
</html>
