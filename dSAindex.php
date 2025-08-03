<?php
include'php/Config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../dSAcss/dSAstyles.css">
    <title>Document</title>
</head>
<body>
    <div class="main-container">
    
        <div class="header">
                <div class="header-logo">
                    RIOsafari.
                </div>
    
                <div class="header-navigationbar">
                    <ul>
                        <li><a href="http://">Location</a></li>
                        <li><a href="http://">Pricing</a></li>
                        <li><a href="http://">Gallery</a></li>
                        <li><a href="http://">Dashboard</a></li>
                        <li><a href="http://">Contact Us</a></li>
                        <li><a href="http://">About Us</a></li>
                        
                    </ul>
                </div>
    
                <div class="header-login">
                    <button class="login-button">Sign In</button>  
               </div>
        </div>
        <div class="contaiertable1">
            <!-- 1st table -->
            <!-- <button onclick="location.href='index.php'">Add User</button> -->
            <br><br>

            <table border="1" width="100%">
                <tr>
                    <th class="col1">paymentId</th>
                    <th class="col1">CardType</th>
                    <th class="col1">cardNumber</th>
                    <th class="col1">cvvCode</th>
                    <th class="col1">expDate</th>
                </tr>

                <?php
                $sql = "SELECT * FROM payment";
                $result = mysqli_query($con, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $ID = $row['paymentId'];
                        $CardType = $row['CardType'];
                        $cardNumber = $row['cardNumber'];
                        $cvvCode = $row['cvvCode'];
                        $expDate = $row['expDate'];

                        echo "<tr>
                                <td>".$ID."</td>
                                <td>".$CardType."</td>
                                <td>".$cardNumber."</td>
                                <td>".$cvvCode."</td>
                                <td>".$expDate."</td>
                                <td>
                                    <button><a href='php/updateData.php?ID=".$ID."'>Update</a></button>
                                    <button><a href='php/dataDe.php?deleid=".$ID."'>Delete</a></button>
                                </td>
                            </tr>";
                    }
                }
                ?>
            </table>
        </div>

    
        <div class="footer">
    
            <div class="firstrow">
                <div class="footer-logo">
                    RIOsafari.
                </div>
    
                <div class="footer-navigationbar">
                    <ul>
                        <li><a href="http://">Location</a></li>
                        <li><a href="http://">Pricing</a></li>
                        <li><a href="http://">Gallery</a></li>
                        <li><a href="http://">Dashboard</a></li>
                        <li><a href="http://">Contact Us</a></li>
                        <li><a href="http://">About Us</a></li>  
                    </ul>               
                </div>
                <div class="footer-login">
                    <button class="login-button">Sign In</button>  
               </div>
            </div>
    
            <div class="secondrow">
                <div class="socialMediaButton">
                    <a href="#" class="fa fa-facebook"></a>
                    <a href="#" class="fa fa-twitter"></a>
                    <a href="#" class="fa fa-instagram"></a>
                </div>
            </div>
    
            <div class="center-horizontal-line">
                <hr class="horizontalLine">
            </div>
    
            <div class="copyright">
                &copy;2023 RIOsafari. All rights reserved.
            </div>
          
        </div>
    </div>
</body>
</html>