<?php
$con= mysqli_connect("localhost","root","","project");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="stl.css">
    <title>Document</title>
</head>
<body>
</html>
<section class="vh-100" >
  <div class="container-fluid" >
    <div class="row">
      <div class="col-sm-12 text-black">

        <div class="px-5 ms-xl-4">
          <i class="fas fa-crow fa-2x me-3 pt-5 mt-xl-4" style="color: white;"></i>
        </div>

        <div class="d-flex align-items-center h-custom-2 px-5 ms-xl-4 mt-5 pt-5 pt-xl-0 mt-xl-n5">

          <form style="width: 23rem; margin-left:40%; margin-top: 10%; position:relative;" method="post" action="">

            <h3 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px; color:whitesmoke">Log in</h3>

            <div class="form-outline mb-4">
              <input type="type" id="form2Example18" class="form-control form-control-lg" name="username"/>
              <label class="form-label" for="form2Example18" style="color:whitesmoke">Username</label>
            </div>

            <div class="form-outline mb-4">
              <input type="password" id="form2Example28" class="form-control form-control-lg" name="password" />
              <label class="form-label" for="form2Example28" style="color:whitesmoke">Password</label>
            </div>

            <div class="pt-1 mb-4">
              <input type="submit" name="s1" value="Login">
            </div>

            <p style="color:whitesmoke">Don't have an account? <a href="register.php" class="link-info">Register here</a></p>

          </form>

        </div>

     
    </div>
  </div>
</section>
<?php
if(isset($_POST['s1'])){
    $u = $_POST['username'];
    $p = $_POST['password'];
    $query = "select * from users where username='$u' and password = '$p'";
    $r = mysqli_query($con, $query);
    $c = mysqli_num_rows($r);


    
    if($c>0){
      session_start();
      if($_POST['username']=="admin" && $_POST['password']=="admin"){
        $_SESSION['run']="asd";
        $_SESSION['oh']="wow";
        $_SESSION['ok']="ok";
        $_SESSION['l1']=$_POST['username'];
        
        header("Location: admin.php");

      }
      else{
      $_SESSION['run']="asd";
      $_SESSION['l1']=$_POST['username'];
       echo "<script>window.location.href='inddex1.php'</script>"; 
      }
    
  }

    else if(empty($u) && empty($p)){
      echo "<script>alert('Username and password fields cannot be empty')</script>";

    }
    else if(empty($u)){
      echo "<script>alert('Username field cannot be empty')</script>";

    }
    else if(empty($p)){
      echo "<script>alert('Password field cannot be empty')</script>";

    }
    
    else{
        echo "<script>alert('Username or password is incorrect')</script>";
        ;
    }
}

?>
</body>
    
