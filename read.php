<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Read Book</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.reader-box{
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    line-height:1.8;
    font-size:16px;
}
.reader-box h2{
    margin-bottom:15px;
}
.reader-box p{
    margin-bottom:14px;
    text-align:justify;
}
footer {
    background: #0d47a1;
    color: white;
    padding: 20px 8%;
    text-align: center;
    position: fixed;
    bottom: 0;
    width: 100%;
    
}
</style>
</head>

<body>

<?php include("../PHP-website/navbar.php"); ?>
<br><br><br>
<div class="reader-box">

<?php
$book = $_GET['book'] ?? 'Book';
echo "<h2>📖 Reading: " . htmlspecialchars($book) . "</h2>";

/* ===== BOOK CONTENT SWITCH ===== */

if($book == "Python Mastery"){
    echo "<p>Python is one of the most powerful and beginner-friendly programming languages in the world. It is widely used in web development, data science, artificial intelligence, automation, and more.</p>
    <p>In this book, you will learn Python from basic syntax to advanced concepts. We start with variables, data types, and control structures. After that, we explore functions, modules, and object-oriented programming.</p>
    <p>By the end of this guide, you will be able to build real-world Python projects confidently.</p>";
}

elseif($book == "Clean Code"){
    echo "<p>Writing clean code is an essential skill for every professional developer. Clean code is easy to read, maintain, and extend.</p>
    <p>This book teaches principles such as meaningful naming, small functions, proper formatting, and solid design practices. You will learn how to avoid common coding mistakes that make software hard to maintain.</p>
    <p>After reading this book, you will develop the habit of writing professional-quality code.</p>";
}

elseif($book == "Data Structures"){
    echo "<p>Data structures are the backbone of efficient programming. They help in organizing and storing data effectively.</p>
    <p>This book covers arrays, linked lists, stacks, queues, trees, and graphs with simple explanations and examples. You will also learn time complexity and when to use each structure.</p>
    <p>Mastering data structures will significantly improve your problem-solving skills.</p>";
}

elseif($book == "Algorithms Unlocked"){
    echo "<p>Algorithms are step-by-step procedures used to solve computational problems efficiently.</p>
    <p>In this book, you will understand searching, sorting, recursion, greedy algorithms, and dynamic programming in an easy way.</p>
    <p>With strong algorithm knowledge, you can write faster and more optimized programs.</p>";
}

elseif($book == "JavaScript Essentials"){
    echo "<p>JavaScript is the language of the web. It makes websites interactive and dynamic.</p>
    <p>This book starts from JavaScript basics like variables, events, and DOM manipulation. Then it moves to modern ES6 features, async programming, and real-world examples.</p>
    <p>By the end, you will be able to build interactive web applications.</p>";
}

elseif($book == "Machine Learning Guide"){
    echo "<p>Machine Learning enables computers to learn from data and make predictions.</p>
    <p>This guide explains supervised and unsupervised learning, regression, classification, and model evaluation in simple language.</p>
    <p>You will also get an introduction to popular ML tools used in the industry.</p>";
}

elseif($book == "Operating System"){
    echo "<p>An operating system acts as a bridge between the user and computer hardware.</p>
    <p>This book explains process management, memory management, file systems, and scheduling algorithms in an easy-to-understand way.</p>
    <p>Understanding OS concepts is essential for every computer science student.</p>";
}

elseif($book == "Computer Networks"){
    echo "<p>Computer networks allow devices to communicate and share resources.</p>
    <p>This book covers network types, OSI model, TCP/IP, routing, switching, and basic network security concepts.</p>
    <p>After reading, you will clearly understand how the internet actually works.</p>";
}

else{
    echo "<p>Book content not available.</p>";
}
?>

</div>

<?php include("../PHP-website/footer.php"); ?>

</body>
</html>