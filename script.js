let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(book) {
    cart.push(book);
    localStorage.setItem("cart", JSON.stringify(cart));
    alert(book + " added to cart");
}

function buyNow() {
    alert("Proceeding to payment...");
}

function readBook() {
    alert("Opening book reader...");
}

function loadCart() {
    let list = document.getElementById("cartList");
    if (!list) return;

    list.innerHTML = "";
    cart.forEach(item => {
        let li = document.createElement("li");
        li.textContent = item;
        list.appendChild(li);
    });
}

loadCart();