let products = [];
const cart = new Map();

const productList = document.getElementById("productList");
const productCount = document.getElementById("productCount");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");
const checkoutForm = document.getElementById("checkoutForm");
const orderMessage = document.getElementById("orderMessage");
const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");

async function fetchProducts() {
    const response = await fetch("/berat_web_site/public/api/products.php");
    const data = await response.json();

    if (!data.success) {
        throw new Error(data.message || "Ürünler yüklenemedi.");
    }

    return data.data;
}

function formatPrice(price) {
    return `$${Number(price).toFixed(2)}`;
}

function renderProducts() {
    const searchText = searchInput.value.toLowerCase();
    const selectedCategory = categoryFilter.value;

    const filteredProducts = products.filter((product) => {
        const matchesSearch =
            product.name.toLowerCase().includes(searchText) ||
            product.description.toLowerCase().includes(searchText);

        const matchesCategory =
            selectedCategory === "" || product.category === selectedCategory;

        return matchesSearch && matchesCategory;
    });

    productCount.textContent = `${filteredProducts.length} ürün listeleniyor`;

    if (filteredProducts.length === 0) {
        productList.innerHTML = `<p class="empty-message">Ürün bulunamadı.</p>`;
        return;
    }

    productList.innerHTML = filteredProducts.map((product) => `
        <div class="product-card">
            <div class="product-preview">
                <img src="${product.image_url}" alt="${product.name}">
            </div>

            <div class="product-info">
                <h3>${product.name}</h3>
                <p>${product.description}</p>

                <div class="product-bottom">
                    <span class="price">${formatPrice(product.price)}</span>
                    <button class="add-btn" onclick="addToCart(${product.id})">
                        Sepete Ekle
                    </button>
                </div>
            </div>
        </div>
    `).join("");
}

function addToCart(productId) {
    const product = products.find((item) => Number(item.id) === Number(productId));

    if (!product) return;

    if (cart.has(productId)) {
        cart.get(productId).quantity += 1;
    } else {
        cart.set(productId, {
            id: Number(product.id),
            name: product.name,
            price: Number(product.price),
            quantity: 1
        });
    }

    renderCart();
}

function updateCartQuantity(productId, quantity) {
    const newQuantity = Number(quantity);

    if (newQuantity <= 0) {
        cart.delete(productId);
    } else {
        cart.get(productId).quantity = newQuantity;
    }

    renderCart();
}

function removeFromCart(productId) {
    cart.delete(productId);
    renderCart();
}

function renderCart() {
    if (cart.size === 0) {
        cartItems.innerHTML = `<p class="empty-message">Sepetiniz boş.</p>`;
        cartTotal.textContent = "$0.00";
        return;
    }

    let total = 0;

    cartItems.innerHTML = [...cart.values()].map((item) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        return `
            <div class="cart-item">
                <div>
                    <strong>${item.name}</strong>
                    <small>${formatPrice(item.price)}</small>
                </div>

                <input 
                    type="number" 
                    min="1" 
                    value="${item.quantity}"
                    onchange="updateCartQuantity(${item.id}, this.value)"
                >

                <button class="remove-btn" onclick="removeFromCart(${item.id})">
                    Sil
                </button>
            </div>
        `;
    }).join("");

    cartTotal.textContent = formatPrice(total);
}

async function placeOrder(event) {
    event.preventDefault();

    orderMessage.textContent = "";

    if (cart.size === 0) {
        orderMessage.textContent = "Sepetiniz boş.";
        orderMessage.style.color = "#b3261e";
        return;
    }

    const items = [...cart.values()].map((item) => ({
        product_id: item.id,
        quantity: item.quantity
    }));

    const orderData = {
        customer_name: document.querySelector("#customerName").value,
        customer_phone: document.querySelector("#customerPhone").value,
        customer_address: document.querySelector("#customerAddress").value,
        items: items
    };

    try {
        const response = await fetch("/berat_web_site/public/api/order.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(orderData)
        });

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.error || data.message || "Sipariş oluşturulamadı.");
        }

        orderMessage.textContent = `Siparişiniz başarıyla oluşturuldu. Sipariş No: #${data.order_id}`;
        orderMessage.style.color = "#2f7d32";

        cart.clear();
        renderCart();
        checkoutForm.reset();

    } catch (error) {
        orderMessage.textContent = error.message;
        orderMessage.style.color = "#b3261e";
    }
}

async function init() {
    try {
        products = await fetchProducts();
        renderProducts();
        renderCart();
    } catch (error) {
        productList.innerHTML = `<p class="empty-message">${error.message}</p>`;
    }
}

searchInput.addEventListener("input", renderProducts);
categoryFilter.addEventListener("change", renderProducts);
checkoutForm.addEventListener("submit", placeOrder);

init();