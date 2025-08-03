<?php
include'Config.php';

if(isset($_REQUEST['deleid'])){
    $paymentId=$_REQUEST['deleid'];

    $sql="DELETE FROM payment WHERE paymentId=$paymentId";
    $result=mysqli_query($con,$sql);
    if($result){
        echo "<script>alert('Delete Data.');</script>";
}
else{
    die("Error Data Delete");
}
} 
?>
