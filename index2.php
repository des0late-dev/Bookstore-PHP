<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="id"><br>

        <input type="text" name="name"><br>
        <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png">
        <input type="submit" name="s1" id="">
       
    </form>
</body>
</html>
<?php
$con=mysqli_connect('localhost','root','','images');
if(isset($_POST["s1"])){
    $target="imgs/".basename($_FILES['file']['name']);
    $id=$_POST[''];
}
?>