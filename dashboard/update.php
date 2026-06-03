<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit;
}
require_once '../common/conn.php';
$id=$_GET['id'];
$edit=$conn->prepare("SELECT* from user where id=?");
$edit->execute([$id]);
// $run=$edit->get_result();
$res=$edit->fetch();
$haserror=false;
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $pincode=$_POST['pincode'];
    $original=$_POST['original'];
    $password=$_POST['password'];
   
  
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
      echo"Enter valid email";
      $haserror=true;
    
    }
    
    if($haserror){
    exit;
    }
    if(!empty($password)){
      if(!password_verify($original,$res['PassWord'])){
      echo "Wrong password ";
      $haserror=true;
    }
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $edit=$conn->prepare("UPDATE user set fName=?,email=?,phoneNo=?,pinCode=? ,PassWord=? where id =?");
    // $edit->bind_param('sssssii',$name,$email,$phone,$pincode,$hash,$status,$id);
    $edit->execute([$name,$email,$phone,$pincode,$hash,$id]);

    echo"success";
    exit;
    }else{
      $edit=$conn->prepare("UPDATE user set fName=?,email=?,phoneNo=?,pinCode=? where id =?");
    // $edit->bind_param('ssssii',$name,$email,$phone,$pincode,$status,$id);
    $edit->execute([$name,$email,$phone,$pincode,$id]);

    echo"success";
    exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      .error{
        color:red;
      }
    </style>
</head>
<body>
  <div class="container shadow mt-3 rounded ">
    <div class="row justify-content-center">
    <h2>Edit Form</h2>
  <div class="form">
    <form action="" method="post" id="editform"data-id="<?= $id ?>">
        <label for="name"  class="form-label">Name:</label><br>
        <input type="text"class="form-control" name="name" id="" value="<?= $res['fName'] ?>">
          <label for="email" class="form-label">Email:</label><br>
        <input type="text"class="form-control" name="email" id=""value="<?= $res['email'] ?>">
          <label for="phone" class="form-label">Phone no:</label><br>
          <input type="text"class="form-control" name="phone" id=""value="<?= $res['phoneNo'] ?>">
          <label for="pincode"  class="form-label">Pin Code:</label><br>
          <input type="text" class="form-control"name="pincode" id=""value="<?= $res['pinCode'] ?>">
          <label for="original"  class="form-label">CurrentPassword:</label>
          <input type="password"class="form-control" name="original" placeholder="To change password write original passwprd">
        <label for="password" class="form-label">change password:</label>
        <input type="password"class="form-control" name="password" id=""value="">
          <button type="submit"class="form-control btn btn-primary mt-2">Update</button>
       
           </form>
    <div class="error"></div>
</div>
  </div>
   </div>
</body>
</html>