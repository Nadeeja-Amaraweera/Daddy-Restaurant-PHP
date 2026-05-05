function paymentGateway() {
  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = () => {
    if (xhttp.readyState == 4 && xhttp.status == 200) {
      var paymentObject = JSON.parse(xhttp.responseText);
      console.log(paymentObject);

      // Payment completed. It can be a successful failure.
      payhere.onCompleted = function onCompleted(orderId) {
        console.log("Payment completed. OrderID:" + orderId);
        // Note: validate the payment and show success or failure page to the customer
      };

      // Payment window closed
      payhere.onDismissed = function onDismissed() {
        // Note: Prompt user to pay again or show an error page
        console.log("Payment dismissed");
      };

      // Error occurred
      payhere.onError = function onError(error) {
        // Note: show an error page
        console.log("Error:" + error);
      };

      // Put the payment variables here
      var payment = {
        sandbox: true,
        merchant_id: paymentObject["merchant_id"], // Replace your Merchant ID
        return_url: "http://localhost/PayHere/", // Important
        cancel_url: "http://localhost/PayHere/", // Important
        notify_url: "http://sample.com/notify",
        order_id: paymentObject["order_id"],
        items: "Bakery Items",
        amount: paymentObject["amount"],
        currency: paymentObject["currency"],
        hash: paymentObject["hash"], // *Replace with generated hash retrieved from backend
        first_name: paymentObject["name"],
        last_name: "Amaraweera",
        email: paymentObject["email"],
        phone: "0764823793",
        address: "No.285, Galle Road",
        city: "Galle",
        country: "Sri Lanka",
        delivery_address: "No. 46, Galle road, Kalutara South",
        delivery_city: "Kalutara",
        delivery_country: "Sri Lanka",
        custom_1: "",
        custom_2: "",
      };

      // Show the payhere.js popup, when "PayHere Pay" is clicked
      payhere.startPayment(payment);
    }
  };

  xhttp.open("GET", "paymentProcess.php", true);
  xhttp.send();
}
