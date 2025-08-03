document.getElementById("payButton").addEventListener("click", function() {
    alert("You've done the payment successfully!");
})

document.addEventListener("DOMContentLoaded",function(){
    const cardNumberInput=document.getElementById("cardNumber")
    
    cardNumberInput.addEventListener("input",function(){
        const cardNumberValue=this.value.replace(/[^0-9]/g,"");
        this.value=cardNumberValue;
    })
})

document.addEventListener("DOMContentLoaded", function () {
    const cardNumberInput = document.getElementById("cardNumber");
  
    cardNumberInput.addEventListener("input", function () {
      // Remove non-numeric characters
      let cardNumberValue = this.value.replace(/[^0-9]/g, "");
  
      // Add a space every four digits (if there are more than four digits)
      if (cardNumberValue.length > 4) {
        cardNumberValue = cardNumberValue.replace(/(.{4})/g, "$1 ");
      }
  
      // Limit the input to 12 digits
      cardNumberValue = cardNumberValue.substring(0, 14);
  
      // Set the formatted value back to the input field
      this.value = cardNumberValue;
    });
  });  

document.addEventListener("DOMContentLoaded",function(){
    const cvvCodeInput=document.getElementById("cvvCode")
    
    cvvCodeInput.addEventListener("input",function(){
        const cvvCodeValue=this.value.replace(/[^0-9]/g,"");
        this.value=cvvCodeValue;
    })
})

document.addEventListener("DOMContentLoaded",function(){
    const radioButtons = document.querySelectorAll('input[type="radio"]');
  // Adding a change event listener to the radio buttons
  radioButtons.forEach((radioButton) => {
    radioButton.addEventListener("change", function () {
      // Checking which radio button is selected
      if (radioButton.id === "visa" && radioButton.checked) {
        alert("You've opted with Visa!");
        // You can perform other actions here for Visa
      } else if (radioButton.id === "mc" && radioButton.checked) {
        alert("You've opted with MasterCard!");
        // You can perform other actions here for MasterCard
      } else if (radioButton.id === "amex" && radioButton.checked) {
        alert("You've opted with American Express!");
        // You can perform other actions here for American Express
      }
    });
  });
})

document.getElementById("payButton").addEventListener("click", function () {
  // Get the input values
  const cardNumberInput = document.getElementById("cardNumber");
  const cvvCodeInput = document.getElementById("cvvCode");
  const expDateInput = document.getElementById("expDate");

  // Check if any of the required fields are empty
  if (cardNumberInput.value === "" || cvvCodeInput.value === "" || expDateInput.value === "") {
    alert("Please fill in all required fields.");
    return; // Stop form submission
  }

  // If all required fields are filled, proceed with payment
  alert("Payment done, proceeding to checkout...");
});