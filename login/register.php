<?php 
// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require '../vendor/autoload.php';
// require_once '../config/db.php';
require_once '../common/conn.php';
$haserror=false;
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $phone=trim($_POST['contact']);
    $pincode=trim($_POST['pincode']);
    $password=trim($_POST['password']);
    $confirmPassword=trim($_POST['confirmpassword']);
    $hashPassword=password_hash($password,PASSWORD_DEFAULT);
    $token=bin2hex(random_bytes(50));
    if($name===''){
      echo"Name is Required <br>";
      $haserror=true;
    }
    if($email===''){
      echo"Email is Required<br>";
      $haserror=true;
    }
    else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
      echo "Invalid email<br>";
      $haserror=true;
    }
    // else{
    //   $check=$conn->prepare("SELECT * FROM user where email=?");
    //   // $check->bind_param('s',$email);
    //   $check->execute([$email]);
    //   // $res=$check->get_result();
    //   $res=$check->fetch();
    //   // if($res->num_rows>0){
    //   if($user){
    //     echo "Already Registered";
    //     $haserror=true;
    //   }
    // }
    if($phone===''){
      echo"Phone no is Required<br>";
      $haserror=true;
    }
    else if(strlen($phone)<10){
      echo"Phone no must contain 10 digits";
      $haserror=true;
    }
    if($password===''){
      echo "Password is required<br>";
      $haserror=true;
    }
    else if($password!==$confirmPassword){
      echo" Confirm password is not matching with password<br>";
       $haserror=true;
    }
    if($haserror){
      exit;
    }
      $tokencode="http://localhost/ajaxTask/task2.o/verify.php?code=$token";
  try{
   $sql="INSERT INTO user(fname,email,phoneNo,pinCode,passWord,token)values(?,?,?,?,?,?)";
    $stmt=$conn->prepare(($sql));
      // $stmt->bind_param("ssssss", $name, $email, $phone,$pincode,$hashPassword,$token);
      // $stmt->execute();
      if($stmt->execute([$name,$email,$phone,$pincode,$hashPassword,$token])){
       
        echo "success";

}
      else{
        echo "error";
      }
  }
  catch(Exception $e){
    die("errr".$e->getMessage());
  }
  
}
 
?>