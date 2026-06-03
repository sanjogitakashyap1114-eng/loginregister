<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: form.php");
    exit;
}
require_once '../common/conn.php';
$sql=$conn->prepare("SELECT * from User where id=?");
// $sql->bind_param('i',$_SESSION['user_id']);
$sql->execute([$_SESSION['user_id']]);
$user=$sql->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
     <div class="container-fluid">
      <h4  class="navbarbrand text-white" href="">Project</h4>
      <!-- menu icon -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
      </button>
        <!-- menu right -->
      <div class="collapse navbar-collapse" id="navbarNav">
      
      <ul class="navbar-nav  ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-primary" href="profile.php">Profile</a>
        </li>
        <li class="nav-item"></li>
         <a class="nav-link text-white bg-danger" href="../login/log-out.php">Log Out</a>
        <li class="nav-item"></li>
      </ul>
     </div>
  </nav>
   <div class="container-fluid mt-3">
        <div class="row justify-content-center">
            <div class="card mt-4 shadow border bg-dark text-white" style="width:70%">
                <img class=" mt-3 rounded-circle img-fluid border border-1 border-success mx-auto d-block"src="data:image/png;base64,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" alt="">
                <div class="card-body">
                <div class="card-title text-center">
                <h1><?php echo"Welcome {$_SESSION['name']}"?></h1>
                
                <h3><?php echo "Registration id:{$_SESSION['user_id']}" ?></h3>
            
            </div>
            <div class="card-text text-center">
                <p><?php echo "Email:{$user['email']}" ?></p>
                <p><?php echo "Contact:{$user['phoneNo']}" ?></p>
               <p><?php echo "Registration id:{$user['pinCode']}" ?></p>

            </div>
            </div>
        </div>
   </div> 
</body>
</html>