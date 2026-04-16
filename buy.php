<?php
// 🔹 DB CONNECTION
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔹 GET DATA FROM URL
$book  = $_GET['book']  ?? "Unknown Book";
$price = $_GET['price'] ?? "0.00";

// 🔹 PAYMENT SAVE
if(isset($_POST['pay'])){
    $book_name = $_POST['book'];
    $price     = $_POST['price'];
    $qty       = $_POST['qty'];
    $total     = $_POST['total'];

    $conn->query("INSERT INTO orders (book_name, price, quantity, total)
                  VALUES ('$book_name','$price','$qty','$total')");

    echo "<script>
        alert('🎉 Payment Successful!');
        window.location.href='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment</title>

<style>
/* ⚠️ SAME CSS (NO CHANGE) */
body{font-family: Arial;background:#f4f6fb;padding:40px;}
.box{max-width:500px;margin:auto;background:white;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
h1{text-align:center;margin-bottom:20px;}
.price{color:#27ae60;font-size:22px;font-weight:bold;}
label{display:block;margin-top:15px;font-weight:600;}
input, select{width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:6px;}
.total{font-size:20px;font-weight:bold;color:#e67e22;margin-top:15px;}
button{width:100%;margin-top:20px;padding:12px;border:none;background:#0d47a1;color:white;font-size:16px;border-radius:6px;cursor:pointer;}
button:hover{background:#08306b;}
</style>
</head>

<body>

<div class="box">
    <h1>💳 Payment</h1>

    <form method="POST">
        <p><b>Book:</b> <?php echo htmlspecialchars($book); ?></p>
        <p class="price">Price: 
            <span id="price"><?php echo htmlspecialchars($price); ?></span>
        </p>

        <!-- hidden fields -->
        <input type="hidden" name="book" value="<?php echo $book; ?>">
        <input type="hidden" name="price" value="<?php echo $price; ?>">

        <!-- Quantity -->
        <label>Quantity</label>
        <input type="number" id="qty" name="qty" value="1" min="1">

        <div class="total">
            Total: <span id="total"><?php echo htmlspecialchars($price); ?></span>
        </div>

        <!-- hidden total -->
        <input type="hidden" id="totalInput" name="total">

        <!-- Payment Form -->
        <label>Card Holder Name</label>
        <input type="text" required>

        <label>Card Number</label>
        <input type="text" required>

        <label>CVV</label>
        <input type="password" maxlength="3" required>

        <button type="submit" name="pay">✅ Pay Now</button>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const priceEl = document.getElementById("price");
    const qtyInput = document.getElementById("qty");
    const totalBox = document.getElementById("total");
    const totalInput = document.getElementById("totalInput");

    let price = parseFloat(priceEl.textContent.replace(/[^\d.]/g, "")) || 0;

    function updateTotal() {
        let qty = parseInt(qtyInput.value);

        if (isNaN(qty) || qty < 1) {
            qty = 1;
            qtyInput.value = 1;
        }

        let total = price * qty;

        totalBox.textContent = total.toFixed(2);
        totalInput.value = total.toFixed(2); // 🔥 PHP ko send hoga
    }

    qtyInput.addEventListener("input", updateTotal);
    updateTotal();
});
</script>

</body>
</html>