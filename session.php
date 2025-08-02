<?php
session_name("asd");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

</head>
<body>
<h5>Ordered data</h5>

<!-- <?php

foreach($_SESSION['asd'] as $key => $value){
    echo $value['id'];
}
?> -->
<table class="table table-dark">
    
<th>ID</th>
<th>Book name</th>
<th>Price details</th>
<th>Total price</th>

<?php
$total=0;
foreach ($_SESSION["asd"] as $key => $value) {

    ?>
    <tr>
        <td><?php echo $value["id"]; ?></td>
        <td><?php echo $value["name"]; ?></td>
        <td>$ <?php echo $value["quantity"]; ?></td>
        <td>  $ <?php echo number_format($value["quantity"] * $value["price"]); ?></td>
    </tr>
    <?php
    $total = $total + ($value["quantity"] * $value["price"]);
}

?>
<tr>
                            <td colspan="3" align="right">Total</td>
                            <th align="right">$ <?php echo number_format($total, 1); ?></th>
                            
                        </tr>
</table>    
</body>
</html>
