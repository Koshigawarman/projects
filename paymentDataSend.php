<?php
include'Config.php';
//read the value
if (isset($_POST['pay'])) {
    $radio = $_POST['radio-group'];
    $cardNumber = $_POST['cardNumber'];
    $cvvCode = $_POST['cvvCode'];
    $expDate = $_POST['expDate']; // Retrieve the date from the form
    $formattedDate = date('m-d-Y', strtotime($expDate)); // Format the date
    

     //send  it to databese
    $sql = "INSERT INTO payment(CardType,cardNumber, cvvCode, expDate)
     VALUES ('$radio', '$cardNumber', '$cvvCode', '$expDate')";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "Data entry successful!";
        //  echo'<script>alert("Data Entry success");</script>';
       //  header('location:Review.php');
        exit();
    } else {
        die("Error: " . mysqli_error($con));
    }
}
?>
<!-- Reference :- IWT lecture Sheet -->