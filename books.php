<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Management System</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ===== PAGE STYLE ===== */
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
}

.section-title{
    text-align:center;
    margin:30px 0;
}

/* ===== BOOK GRID ===== */
.books-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    padding:20px;
}

.book-card{
    background:#fff;
    border-radius:12px;
    padding:15px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    transition:0.3s;
}

.book-card:hover{
    transform:translateY(-6px);
}

.book-card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:8px;
}

.price{
    font-weight:bold;
    margin:8px 0;
    color:#007bff;
}

/* ===== BUTTONS ===== */
.buttons{
    display:flex;
    flex-direction:column;
    gap:6px;
}

.buttons button{
    padding:8px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
}

.buy{ background:#28a745; color:white; }
.read{ background:#007bff; color:white; }
.cart{ background:#ff9800; color:white; }

.buttons button:hover{
    opacity:0.9;
}

/* ===== CART LINK ===== */
.cart-link{
    display:block;
    text-align:right;
    padding:15px 25px;
    font-weight:bold;
    text-decoration:none;
}
</style>
</head>

<body>

<?php include("../PHP-website/navbar.php"); ?>

<a href="cart.php" class="cart-link">Cart 🛒</a>

<section id="books">
<h2 class="section-title">Popular Books</h2>

<div class="books-container">

<!-- Book 1 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4">
<h3>Python Mastery</h3>
<p>Become expert in Python programming step by step.</p>
<div class="price">₹300.99</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Python Mastery">Read Book</button>
<button class="cart" data-book="Python Mastery">Add to Cart</button>
</div>
</div>

<!-- Book 2 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6">
<h3>Clean Code</h3>
<p>Best practices for writing maintainable software.</p>
<div class="price">₹310.50</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Clean Code">Read Book</button>
<button class="cart" data-book="Clean Code">Add to Cart</button>
</div>
</div>

<!-- Book 3 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1512820790803-83ca734da794">
<h3>Data Structures</h3>
<p>Learn core programming concepts and algorithms.</p>
<div class="price">₹299.99</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Data Structures">Read Book</button>
<button class="cart" data-book="Data Structures">Add to Cart</button>
</div>
</div>

<!-- Book 4 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f">
<h3>Algorithms Unlocked</h3>
<p>A clear guide to understanding common algorithms.</p>
<div class="price">₹525.00</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Algorithms Unlocked">Read Book</button>
<button class="cart" data-book="Algorithms Unlocked">Add to Cart</button>
</div>
</div>

<!-- Book 5 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353">
<h3>JavaScript Essentials</h3>
<p>Master the fundamentals of JavaScript programming.</p>
<div class="price">₹275.15</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="JavaScript Essentials">Read Book</button>
<button class="cart" data-book="JavaScript Essentials">Add to Cart</button>
</div>
</div>

<!-- Book 6 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f">
<h3>Machine Learning Guide</h3>
<p>Explore machine learning concepts with real examples.</p>
<div class="price">₹699</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Machine Learning Guide">Read Book</button>
<button class="cart" data-book="Machine Learning Guide">Add to Cart</button>
</div>
</div>

<!-- Book 7 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8">
<h3>Operating System</h3>
<p>Understand core OS concepts easily.</p>
<div class="price">₹450</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Operating System">Read Book</button>
<button class="cart" data-book="Operating System">Add to Cart</button>
</div>
</div>

<!-- Book 8 -->
<div class="book-card">
<img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c">
<h3>Computer Networks</h3>
<p>Networking fundamentals explained clearly.</p>
<div class="price">₹899</div>
<div class="buttons">
<button class="buy">Buy Now</button>
<button class="read" data-book="Computer Networks">Read Book</button>
<button class="cart" data-book="Computer Networks">Add to Cart</button>
</div>
</div>

</div>
</section>

<?php include("../PHP-website/footer.php"); ?>

<!-- ✅ FINAL SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ✅ ADD TO CART
    document.querySelectorAll(".cart").forEach(btn => {
        btn.addEventListener("click", function () {
            const bookName = this.getAttribute("data-book");

            fetch("cart.php?add=" + encodeURIComponent(bookName))
            .then(res => res.text())
            .then(data => {
                console.log(data); // debug
                alert("✅ '" + bookName + "' added to cart!");
            })
            .catch(err => {
                console.error(err);
                alert("❌ Error adding to cart");
            });
        });
    });

    // ✅ READ BOOK
    document.querySelectorAll(".read").forEach(btn => {
        btn.addEventListener("click", function () {
            const bookName = this.getAttribute("data-book");
            window.location.href = "read.php?book=" + encodeURIComponent(bookName);
        });
    });

    // ✅ BUY NOW
    document.querySelectorAll(".buy").forEach(button => {
        button.addEventListener("click", function () {

            let card = this.closest(".book-card");

            let bookName = card.querySelector("h3").innerText;
            let priceText = card.querySelector(".price").innerText;

            let price = priceText.replace("₹","");

            window.location.href =
                "buy.php?book=" + encodeURIComponent(bookName) +
                "&price=" + encodeURIComponent(price);
        });
    });

});
</script>
</body>
</html>