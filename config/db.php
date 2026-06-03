<?php
$host="localhost";
$user="root";
$password="";
$database="task";
$conn=new mysqli($host,$user,$password,$database);
if($conn->connect_errno){
 die("Connection failed: " . $conn->connect_error);
}
// else{
//     echo"success";
// }
?>