// Initialize the cart from localStorage, or set it to an empty array if not present
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Function to add items to the cart
function addToCart(itemName, price) {
    let item = cart.find(i => i.name === itemName);
    
    if (item) {
        // If the item exists, increase its quantity
        item.quantity++;
    } else {
        // If it doesn't exist, add the item to the cart with quantity 1
        cart.push({ name: itemName, price: price, quantity: 1 });
    }

    // Save the updated cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${itemName} has been added to your cart!`);

    // Redirect to cart.html to display the updated cart
    window.location.href = "cart.html";
}

// Function to load and display the cart items on cart.html
function loadCart() {
    const cartItems = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    cartItems.innerHTML = ''; // Clear existing cart items in the table

    let total = 0;

    // Loop through each item in the cart and generate the table rows
    cart.forEach((item, index) => {
        let row = `
            <tr>
                <td>${item.name}</td>
                <td>Rs.${item.price}</td>
                <td>
                    <input type="number" value="${item.quantity}" min="1" 
                           onchange="updateQuantity(${index}, this.value)">
                </td>
                <td>Rs.${item.price * item.quantity}</td>
                <td><button onclick="removeItem(${index})">Remove</button></td>
            </tr>
        `;
        cartItems.innerHTML += row;
        total += item.price * item.quantity; // Calculate the total
    });

    // Update the total price in the cart
    cartTotal.textContent = total;
}

// Function to update the quantity of an item
function updateQuantity(index, newQuantity) {
    cart[index].quantity = parseInt(newQuantity);
    localStorage.setItem('cart', JSON.stringify(cart)); // Save updated cart
    loadCart(); // Reload the cart to reflect changes
}

// Function to remove an item from the cart
function removeItem(index) {
    cart.splice(index, 1); // Remove the item at the specified index
    localStorage.setItem('cart', JSON.stringify(cart)); // Save updated cart
    loadCart(); // Reload the cart to reflect removal
}

// Function to handle form submission for placing an order
document.getElementById('address-form').addEventListener('submit', function(e) {
    e.preventDefault();

    let name = document.getElementById('name').value;
    let address = document.getElementById('address').value;
    let phone = document.getElementById('phone').value;

    if (cart.length > 0) {
        alert(`Order placed successfully! Thank you, ${name}. Your order will be delivered to: ${address}`);
        localStorage.removeItem('cart'); // Clear cart after placing order
        window.location.href ="index.html"; // Redirect back to the menu page
    } else {
        alert('Your cart is empty!');
    }
});

// Optional: If you want to submit the cart data via Fetch API (server-side processing)
document.getElementById("address-form").addEventListener("submit", function(event) {
    event.preventDefault();

    // Gather form data
    const name = document.getElementById('name').value;
    const address = document.getElementById('address').value;
    const phone = document.getElementById('phone').value;

    // Get cart items from localStorage
    const cartItems = JSON.stringify(cart); // Get items from the cart
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0); // Calculate total

    // Prepare form data to send
    const formData = new FormData();
    formData.append("name", name);
    formData.append("address", address);
    formData.append("phone", phone);
    formData.append("cart_items", cartItems);
    formData.append("total", total);

    // Send data to the server using Fetch API
    fetch('order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data); // Handle server response
    })
    .catch(error => {
        console.error("Error:", error);
    });
});

// Load the cart when the page is ready
window.onload = loadCart;
