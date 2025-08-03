<?php
include'updateValue.php'?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Croissant+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../pPcss/pPstyles.css">
    <title>Payment page</title>
</head>

<body>

  <div class="main-container">
    
    <!-- <div class="header">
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
    </div> -->

    <form  method="POST">

    <div class="parent">

      <div class="upperBox">

        <div class="cardBox">

          <div class="logoBox">
            <div class="visa">
            <img src="../image/visa.png" alt="visa" class="visa">
          </div>

          <div class="mc">
            <img src="../image/mc.png" alt="MaCa" class="mc">
          </div>

          <div class="amex">
            <img src="../image/amex.png" alt="AmEx" class="amex">
          </div>
          </div>

          <div class="buttonBox">
            <input type="radio" id="visa" name="radio-group">
            <!-- <label for="option1">visa</label> -->

            <input type="radio" id="mc" name="radio-group">
            <!-- <label for="option2">mc</label> -->

            <input type="radio" id="amex" name="radio-group">
            <!-- <label for="option3">amex</label> -->
          </div>

        </div>

        <div class="info">

          <div class="infoBox">
            <div class="cardNumber">
              <label><b>CARD NUMBER >>> </b></label>
              <input type="text" style="text-align: center;" placeholder="Enter Without Space" id="cardNumber" name="cardNumber" minlength="14" maxlength="14" required>
            </div>
  
            <div class="cvvCode">
              <label><b>CVV CODE  >>> </b></label>
              <input type="text" style="text-align: center;" placeholder="XXX" id="cvvCode" name="cvvCode" minlength="3" maxlength="3" required>
            </div>
  
            <div class="expDate">
              <label><b>EXP. DATE >>> </b></label>
              <input type="date" id="expDate" name="expDate">

            </div>
          </div>

        </div>

      </div>

      <div class="lowerBox">

        <div class="disclaimer">
          <div class="content">

          <p><b>DISCLAIMER !</b></p>
          <br>
            <p> Please be aware that card payments may be subject to processing fees, interest charges, and terms and conditions set by your card issuer or financial institution. It is essential to review and understand these terms before making any card payments. Additionally, always ensure the security of your card information and use trusted and secure payment methods to protect your financial data.</p>
          </div>
        </div>

        <div class="payBox">
          <button id="payButton" name="submit">PAY</button>
        </div>
      
      </div>
    </div>
    </form>
    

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

    <script src="../pPjs/pPscript.js"></script>
</body>
</html>