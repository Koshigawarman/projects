<?php	
include 'Config.php';
// create variable for id
// $_IID = $_POST['ID'];

$ID = isset($_POST['ID']) ? $_POST['ID'] : null;
if ($ID !== null) {
    // Proceed with your code that uses $ID



$sql = "SELECT * FROM  payment WHERE paymentId=$_IID";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);


$cardtype = $row['CardType'];
$cardNumber = $row['cardNumber'];
$cvvCode = $row['cvvCode'];
$expDate = $row['expDate'];

if(isset($_POST['submit'])) {
    $radio = $_POST['radio-group'];
    $cardNumber = $_POST['cardNumber'];
    $cvvCode = $_POST['cvvCode'];
    $expDate = $_POST['expDate']; // Retrieve the date from the form
    $formattedDate = date('mm-dd-yy', strtotime($expDate)); // Format the date

    $sql = "UPDATE payment  SET CardType='$radio', cardNumber='$cardNumber', cvvCode='$cvvCode', expDate='$expDate' WHERE paymentId=$_IID";


    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "DATA Update SUCCESSFUL";
       
        exit();
    } else {
        die("Error: " . mysqli_error($con));
    }
}

} else {
    // Handle the case where 'ID' is not provided in the POST data
}
?>