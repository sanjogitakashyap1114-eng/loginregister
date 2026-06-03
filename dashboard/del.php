<?php
require_once '../common/conn.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit;
}
$id=$_POST['id'];

    $del=$conn->prepare("DELETE from user where id=? ");
    $del->execute([$id]);
    echo"success";

?>