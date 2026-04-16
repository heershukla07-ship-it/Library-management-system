<?php
$conn = new mysqli("localhost","root","","library_db");

$book = $_GET['book'];

$conn->query("INSERT INTO cart (book_name) VALUES ('$book')");

echo "Added";
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php 
include("../PHP-website/navbar.php");
?>
<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-content">
        <h1>Welcome to the Future of Library Management</h1>
        <p>
            Discover a smarter way to manage books, students, and records with our advanced 
            Library Management System. Designed to simplify cataloging, borrowing, and tracking, 
            our system provides a seamless digital experience for librarians and students alike.
            Organize thousands of books efficiently, manage member registrations, track due dates,
            generate reports, and access everything from one powerful dashboard.
            Whether you are running a school, college, or public library, our platform ensures 
            smooth and efficient operations with modern technology and user-friendly design.
        </p>
        <!--<button class="btn">Explore Books</button>-->
    </div>
</section>

<!-- BOOKS -->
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

    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <h2 class="section-title">About Us</h2>
  

    <p>
        Welcome to our Library Management System. Our platform is designed to simplify,
        organize, and automate traditional library operations in a modern digital way.
        In today’s fast-growing technological world, manual library management becomes
        time-consuming and error-prone. Our system eliminates these problems by providing
        a smart, secure, and efficient solution.
    </p>

    <p>
        This Library Management System helps librarians manage book records, member
        information, issue-return activities, and fine calculations with ease. Students
        and members can quickly search books, read online content, and manage their cart
        without standing in long queues. Our goal is to make knowledge more accessible,
        organized, and user-friendly for everyone.
    </p>

    <h2>📌 Our Mission</h2>
    <p>
        Our mission is to digitize and modernize traditional libraries by providing a
        secure, reliable, and easy-to-use platform. We aim to reduce paperwork,
        minimize human errors, and improve overall library efficiency through smart
        technology solutions.
    </p>
</section>

<!-- FOOTER -->
<?php 
include("../PHP-website/footer.php");
?>

<script>
    
document.addEventListener("DOMContentLoaded", function () {

let cart = JSON.parse(localStorage.getItem("cart")) || [];

// ✅ ADD TO CART
document.querySelectorAll(".cart").forEach(btn => {
    btn.addEventListener("click", function () {
        const bookName = this.getAttribute("data-book");
        cart.push(bookName);
        localStorage.setItem("cart", JSON.stringify(cart));
        alert("✅ '" + bookName + "' added to cart!");
    });
});

// ✅ READ BOOK — SAME WEBSITE
document.querySelectorAll(".read").forEach(btn => {
    btn.addEventListener("click", function () {
        const bookName = this.getAttribute("data-book");
        window.location.href = "read.php?book=" + encodeURIComponent(bookName);
    });
});

});
// BUY NOW → open new page with book + price
document.querySelectorAll(".buy").forEach(button => {
    button.addEventListener("click", function () {

        let card = this.closest(".book-card");

        let bookName = card.querySelector("h3").innerText;
        let priceText = card.querySelector(".price").innerText;

        // $ remove karke number lo
        let price = priceText.replace("$","");

        window.location.href =
            "buy.php?book=" + encodeURIComponent(bookName) +
            "&price=" + encodeURIComponent(price);
    });
});
</script>

</body>
</html>