<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ ADD TO CART (from books.php)
if (isset($_GET['add'])) {
    $book = $conn->real_escape_string($_GET['add']);
    
    // Check if book already exists
    $check = $conn->query("SELECT id FROM cart WHERE book_name = '$book'");
    if ($check->num_rows == 0) {
        $sql = "INSERT INTO cart (book_name) VALUES ('$book')";
        $conn->query($sql);
        echo "added";
    } else {
        echo "exists";
    }
    exit();
}

// ✅ REMOVE SINGLE ITEM
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    $conn->query("DELETE FROM cart WHERE id = $id");
    echo "removed";
    exit();
}

// ✅ CLEAR CART
if (isset($_GET['clear'])) {
    $conn->query("DELETE FROM cart");
    echo "cleared";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart - Library Management System</title>
<link rel="stylesheet" href="style.css">
<style>
/* ===== GLOBAL ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    
}

body {
    body {
    background: #f4f6f9; /* same light background as login */
    font-family: 'Segoe UI', sans-serif;
}
    color: #333;
    min-height: 100vh;
}



/* ===== MAIN CONTENT ===== */

.cart-container {
    max-width: 700px;
    margin: 60px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.main-container {
    margin-top: 100px;
    margin-bottom: 280px;
    padding: 20px;
    min-height: calc(100vh - 380px);
}

/* ===== CART CONTAINER ===== */
.cart-wrapper {
    max-width: 1000px;
    margin: 0 auto;
    animation: fadeInUp 0.6s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cart-header {
    text-align: center;
    margin-bottom: 40px;
    color: #000;
}



.cart-card {
    background: white;
    border-radius: 25px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    overflow: hidden;
    backdrop-filter: blur(10px);
}

.cart-stats {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.cart-stats h3 {
    font-size: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.cart-count-badge {
    background: #ff6b6b;
    padding: 8px 18px;
    border-radius: 50px;
    font-weight: bold;
    font-size: 18px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

/* ===== CART ITEMS ===== */
.cart-items-container {
    padding: 20px;
    max-height: 500px;
    overflow-y: auto;
}

.cart-title {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}

.cart-item {
    background: #f9fafb;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.cart-item:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    background: white;
}

.book-details {
    flex: 1;
}

.book-title {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.book-title:before {
    content: "📖";
    font-size: 22px;
}

.book-meta {
    font-size: 13px;
    color: #7f8c8d;
    display: flex;
    gap: 15px;
}

.book-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.remove-btn {
    background: #e74c3c;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
}

.remove-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(238, 90, 82, 0.4);
}

/* ===== EMPTY CART ===== */
.empty-cart {
    text-align: center;
    padding: 80px 20px;
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 20px;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.empty-cart h3 {
    font-size: 28px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.empty-cart p {
    font-size: 16px;
    color: #7f8c8d;
    margin-bottom: 30px;
}

.browse-btn {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 30px;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.browse-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

/* ===== CART ACTIONS ===== */
.cart-actions {
    padding: 20px 30px;
    background: #f8f9fa;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    border-top: 1px solid #e0e0e0;
}


.clear-btn {
    background: #bdc3c7;
    color: black;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
}

.clear-btn:hover {
    background: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(231, 76, 60, 0.4);
}


/* ===== FOOTER ===== */


/* ===== SCROLLBAR ===== */
.cart-items-container::-webkit-scrollbar {
    width: 8px;
}

.cart-items-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.cart-items-container::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 10px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .cart-header h1 {
        font-size: 32px;
        padding: 8px 20px;
    }
    
    .cart-stats {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .cart-item {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .book-title {
        justify-content: center;
    }
    
    .book-meta {
        justify-content: center;
    }
    
    .cart-actions {
        flex-direction: column;
    }
    
    .clear-btn, .checkout-btn {
        justify-content: center;
    }
    
    nav ul {
        gap: 10px;
    }
    
    nav ul li a {
        padding: 5px 10px;
        font-size: 12px;
    }
}
</style>
</head>
<body>
    <?php include("../PHP-website/navbar.php"); ?>
    
    <div class="main-container">
        <div class="cart-wrapper">
            <div class="cart-header">
                <h1>🛒 Your Cart</h1>
            </div>
            
            <div class="cart-card">
                <?php
                $sql = "SELECT * FROM cart ORDER BY added_at DESC";
                $result = mysqli_query($conn, $sql);
                $cart_count = mysqli_num_rows($result);
                ?>
                
                <div class="cart-stats">
                    <h3>
                        <span>📚</span> Shopping Cart
                    </h3>
                    <div class="cart-count-badge">
                        <?php echo $cart_count; ?> Item<?php echo $cart_count != 1 ? 's' : ''; ?>
                    </div>
                </div>
                
                <div class="cart-items-container">
                    <?php if ($cart_count == 0): ?>
                        <div class="empty-cart">
                            <div class="empty-icon">🛒</div>
                            <h3>Your cart is empty!</h3>
                            <p>Looks like you haven't added any books to your cart yet.</p>
                            <a href="books.php" class="browse-btn">📖 Browse Books</a>
                        </div>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="cart-item" data-id="<?php echo $row['id']; ?>">
                                <div class="book-details">
                                    <div class="book-title">
                                        <?php echo htmlspecialchars($row['book_name']); ?>
                                    </div>
                                    <div class="book-meta">
                                        <span>📅 Added: <?php echo date('M d, Y', strtotime($row['added_at'])); ?></span>
                                        <span>🕐 Time: <?php echo date('h:i A', strtotime($row['added_at'])); ?></span>
                                    </div>
                                </div>
                                <button class="remove-btn" onclick="removeFromCart(<?php echo $row['id']; ?>)">
                                    🗑️ Remove
                                </button>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                
                <?php if ($cart_count > 0): ?>
                <div class="cart-actions">
                    <button class="clear-btn" onclick="clearCart()">
                        🗑️ Clear All
                    </button>
                    
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include("../PHP-website/footer.php"); ?>
    
    <script>
    // Remove single item from cart
    function removeFromCart(id) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            fetch(`cart.php?remove=${id}`)
                .then(response => response.text())
                .then(data => {
                    if (data === 'removed') {
                        showNotification('✅ Item removed from cart!', 'success');
                        setTimeout(() => location.reload(), 500);
                    }
                })
                .catch(error => {
                    showNotification('❌ Failed to remove item', 'error');
                });
        }
    }
    
    // Clear entire cart
    function clearCart() {
        if (confirm('⚠️ Are you sure you want to clear your entire cart? This action cannot be undone.')) {
            fetch('cart.php?clear=true')
                .then(response => response.text())
                .then(data => {
                    if (data === 'cleared') {
                        showNotification('🗑️ Cart cleared successfully!', 'success');
                        setTimeout(() => location.reload(), 500);
                    }
                })
                .catch(error => {
                    showNotification('❌ Failed to clear cart', 'error');
                });
        }
    }
    
    
    // Show beautiful notification
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.textContent = message;
        
        const colors = {
            success: 'linear-gradient(135deg, #27ae60 0%, #229954 100%)',
            error: 'linear-gradient(135deg, #e74c3c 0%, #c0392b 100%)',
            info: 'linear-gradient(135deg, #3498db 0%, #2980b9 100%)'
        };
        
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            background: ${colors[type]};
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            z-index: 10000;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            font-weight: 500;
            font-size: 14px;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 2000);
    }
    
    // Add animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    </script>
    
</body>
</html>