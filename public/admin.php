<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Berat Cafe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="admin-header">
    <div>
        <h1>Admin Panel</h1>
        <p>Siparişleri buradan takip edebilirsin.</p>
    </div>

    <a href="index.php" class="hero-btn">Siteye Dön</a>
</header>

<main class="admin-container">
    <section class="admin-card">
        <h2>Gelen Siparişler</h2>
        <div id="ordersList" class="orders-list"></div>
    </section>
</main>

<script>
const ordersList = document.getElementById("ordersList");

async function loadOrders() {
    try {
        const response = await fetch("/berat_web_site/public/api/orders.php");
        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || "Siparişler yüklenemedi.");
        }

        const orders = result.data;

        if (!orders || orders.length === 0) {
            ordersList.innerHTML = "<p>Henüz sipariş yok.</p>";
            return;
        }

        ordersList.innerHTML = orders.map(order => `
            <div class="order-card">
                <div class="order-top">
                    <h3>Sipariş #${order.id}</h3>

                    <select class="status-select" onchange="updateStatus(${order.id}, this.value)">
                        <option value="Hazırlanıyor" ${order.status === "Hazırlanıyor" ? "selected" : ""}>Hazırlanıyor</option>
                        <option value="Yolda" ${order.status === "Yolda" ? "selected" : ""}>Yolda</option>
                        <option value="Teslim Edildi" ${order.status === "Teslim Edildi" ? "selected" : ""}>Teslim Edildi</option>
                        <option value="pending" ${order.status === "pending" ? "selected" : ""}>Pending</option>
                    </select>
                </div>

                <p><strong>Müşteri:</strong> ${order.customer_name}</p>
                <p><strong>Telefon:</strong> ${order.customer_phone}</p>
                <p><strong>Adres:</strong> ${order.customer_address}</p>
                <p><strong>Toplam:</strong> $${Number(order.total_amount).toFixed(2)}</p>
                <p><strong>Tarih:</strong> ${order.created_at}</p>
                <button class="delete-order-btn" onclick="deleteOrder(${order.id})">
    Siparişi Sil
</button>
            </div>
        `).join("");

    } catch (error) {
        ordersList.innerHTML = `<p>${error.message}</p>`;
    }
}

async function updateStatus(orderId, status) {

    const response = await fetch("/berat_web_site/public/api/update_status.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            order_id: orderId,
            status: status
        })
    });

    const result = await response.json();

    if (!result.success) {
        alert(result.message || "Durum güncellenemedi.");
        return;
    }

    loadOrders();
}

async function deleteOrder(orderId) {

    const confirmed = confirm("Bu siparişi silmek istediğine emin misin?");

    if (!confirmed) return;

    try {

        const response = await fetch("/berat_web_site/public/api/delete_order.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                order_id: orderId
            })
        });

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || "Sipariş silinemedi.");
        }

        loadOrders();

    } catch (error) {
        alert(error.message);
    }
}

loadOrders();
</script>

</body>
</html>