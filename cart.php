<?php
session_start();
if(isset($_SESSION['run'])){
$con= mysqli_connect('localhost','root','','project');
if(isset($_POST['home'])){

    if(isset($_SESSION['ok']) && isset($_SESSION['oh'])){
        header("Location: admin.php");
    }
    else{
        header("Location: inddex1.php");
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="tests.css">

</head>
<body>
    <div class="container-fluid">
   <div class="col-md-12">
 <div class="row">
  <div class="col-md-12">
    <h2 class="text-center" style="color: white;">Books list</h2>
    <form action="" method="post" class="form-control" style="background-color:black; width:15%;">
    <input type="submit" value="Home" name ="home">

    <select name="filter" id="">
     <option selected value="default">-</option>
    <option value="asc">Sort by ascending price </option>
    <option value="dsc">Sort by descending price</option>
</select>
<input type="submit" value="filter" name="f1">
</form>
    <div class="col-md-12">
        <div class="row">

  
 <?php
    
if (isset($_POST["add_to_cart"])){
    if (isset($_SESSION["asd"])){
        $item_array_id = array_column($_SESSION["asd"],"id"); // Checking for items that are already added in item array id and comparing it with the get method,.
        if (!in_array($_GET["id"],$item_array_id)){  
            $count = count($_SESSION["asd"]);
            $item_array = array(
                'id' => $_GET["id"],
                'name' => $_POST["name"],
                'quantity' => $_POST["price"],
                'price' => $_POST["quantity"],
            );
            $_SESSION["asd"][$count] = $item_array;
            echo '<script>window.location="Cart.php"</script>';
        }else{
            echo '<script>alert("Product is already Added to Cart")</script>';
            echo '<script>window.location="Cart.php"</script>';
        }
    }else{
        $item_array = array(
            'id' => $_GET["id"],
            'name' => $_POST["name"],
            'quantity' => $_POST["price"],
            'price' => $_POST["quantity"],
        );
        $_SESSION["asd"][0] = $item_array;
    }
}
if (isset($_GET["action"])){
    if ($_GET["action"] == "delete"){
        foreach ($_SESSION["asd"] as $keys => $value){
            if ($value["id"] == $_GET["id"]){
                unset($_SESSION["asd"][$keys]);
                echo '<script>alert("Product has been Removed")</script>';
                echo '<script>window.location="Cart.php"</script>';
            }
        }
    }
}


$query="select * from t1";
    $result=mysqli_query($con,$query);
if(isset($_POST['f1'])){
if($_POST['filter']=="asc"){

$query="select * from t1 order by price asc";
    $result=mysqli_query($con,$query);
}
else if($_POST['filter']=="dsc"){
    $query="select * from t1 order by price desc";
    $result=mysqli_query($con,$query);
    
}
else{
    $query="select * from t1";
    $result=mysqli_query($con,$query);
}
}

while($row=mysqli_fetch_array($result)) {?>
<div class="col-md-2">
<form method="POST" action="cart.php?id=<?=$row['id']?>">
<img src="<?=$row['image']?>">
<h4 style="color:white"><?=$row['name'];?></h4>
<h4 style="color:white"><?=number_format($row['price']);?></h4>
<input type="hidden" name="name" value="<?=$row['name']?>">
<input type="hidden" name="price" value="<?=$row['price']?>">
<input type="number" name="quantity" value="1" class="form-control">
<input type="submit" name="add_to_cart" class="btn btn-warning btn-block" value="Add to cart">


</form>
</div>

<?php }
     
?>
 </div>
    </div>
    
        </div>
<div class="col-md-12">
    <h2 class="text-center" style="color:white">Books selected</h2>
   <table class="table">
   <tr>
                <th style="color:white;" >ID</th>
                <th style="color:white;">BookName</th>
                <th style="color:white;">Price Details</th>
                <th style="color:white;">Total Price</th>
                <th style="color:white;">Remove Item</th>
            </tr>

   <?php
   $total=0;
                if(!empty($_SESSION["asd"])){
                    $total = 0;
                    foreach ($_SESSION["asd"] as $key => $value) {
                        ?>
                        <tr>
                            <td style="color:white;"><?php echo $value["id"]; ?></td>
                            <td style="color:white;"><?php echo $value["name"]; ?></td>
                            <td style="color:white;">$ <?php echo $value["quantity"]; ?></td>
                            <td style="color:white;">
                                $ <?php echo number_format($value["quantity"] * $value["price"], 2); ?></td>
                            <td style="color:white;"><a href="cart.php?action=delete&id=<?php echo $value["id"]; ?>"><span
                                        class="text-danger">Remove Item</span></a></td>
                        </tr>
                        <?php
                        $total = $total + ($value["quantity"] * $value["price"]);
                    }
                
                }
              
             ?>
             <tr>
                            <td style="color:white;" colspan="3" align="right">Total</td>
                            <th style="color:white;" align="right">$ <?php echo number_format($total, 2); ?></th>
                             <a href="ok.php">
                                <button >Finalize cart</button>
                             </a>
                        </tr>
                        
               <?php
}

else{
    echo "<script>alert('Please login first')</script>";
    echo "<script>window.location.href = 'login.php';</script>";
}
               ?>
                </table>    
    
</div>
                </div>
            </div>
        </div>
    
</body>
</html>