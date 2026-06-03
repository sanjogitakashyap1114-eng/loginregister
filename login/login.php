<?php
// require_once '../config/db.php';
require_once '../common/conn.php';
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies
if($_SERVER['REQUEST_METHOD']==='POST'){
$username=trim($_POST['username']);
echo " [$username]";
$password=trim($_POST['pass']);
// $hash=password_verify($password,PASSWORD_DEFAULT);
$stmt=$conn->prepare("SELECT * from `user` where email=?");
// if(!$stmt){
//     die("Prepare failed: " . $conn->error);
// }
// $stmt->bind_param('s',$username);
$stmt->execute([$username]);
$user=$stmt->fetch();
if($user){
    // $user=$result->fetch_assoc();
    if(!password_verify($password,$user['PassWord'])){
     echo"Wrong Password";
     exit;
    }
    // if(($user['is_verify']===0)){
    //     echo" Not verified User";
    //  exit;
    // }
    // else if(($user['isActive']===0)){
    //     echo "Your account is deactive.You can't login";
    //     exit;
    // }
    else{
      
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone']=$user['phoneNo'];
        $_SESSION['pin']=$user['pinCode'];
        $_SESSION['name']=$user['fName'];
         echo"success";
         exit;
    }
}else{
    echo"user not found";
}
}
?>