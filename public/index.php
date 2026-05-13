<?php
session_start();
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Cafe & FastFood</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="hero">
    <nav class="navbar">
        <div class="logo">Berat Cafe</div>
      <div class="nav-links">
    <a href="#menu">Menü</a>
    <a href="#cart">Sepet</a>
    <a href="admin.php">Admin</a>

    <?php if (isset($_SESSION["user_id"])): ?>
        <a href="#" class="user-chip"><?php echo htmlspecialchars($_SESSION["user_name"]); ?></a>
        <a href="logout.php">Çıkış</a>
    <?php else: ?>
        <a href="login.php">Giriş</a>
        <a href="register.php">Kayıt</a>
    <?php endif; ?>
</div>
        </div>
    </nav>

    <div class="hero-content">
        <span class="badge">Premium Cafe & FastFood</span>
        <h1>Taze kahve, sıcak lezzetler, hızlı sipariş.</h1>
        <p>Modern, hızlı ve şık online cafe sipariş deneyimi.</p>
        <a href="#menu" class="hero-btn">Menüyü Gör</a>
    </div>
</header>

<main class="container">
    <section id="menu" class="menu-section">
        <div class="section-header">
            <div>
                <h2>Menü</h2>
                <p>Favori kahveni ve lezzetli fast food ürünlerini seç.</p>
            </div>

            <div class="filters">
                <input type="text" id="searchInput" placeholder="Ürün ara...">
                <select id="categoryFilter">
                    <option value="">Tüm Kategoriler</option>
                    <option value="coffee">Kahve</option>
                    <option value="fastfood">Fast Food</option>
                </select>
            </div>
        </div>

        <div class="menu-info">
    <span id="productCount">0 ürün listeleniyor</span>
</div>

<div id="productList" class="product-grid"></div>

        <div id="productList" class="product-grid"></div>
    </section>

    <aside id="cart" class="cart-panel">
        <h2>Sepetim</h2>

        <div id="cartItems" class="cart-items"></div>

        <div class="cart-total">
            Toplam: <span id="cartTotal">$0.00</span>
        </div>

        <h3>Sipariş Bilgileri</h3>

        <form id="checkoutForm" class="checkout-form">
            <input type="text" id="customerName" placeholder="Ad Soyad" required>
            <input type="text" id="customerPhone" placeholder="Telefon Numarası" required>
            <textarea id="customerAddress" placeholder="Teslimat Adresi" required></textarea>
            <button type="submit">Siparişi Tamamla</button>
        </form>

        <p id="orderMessage" class="order-message"></p>
    </aside>
</main>

<footer class="site-footer">
    <!-- <p>HTML, CSS, JavaScript, PHP, MySQL, SQL ve C++ ile geliştirildi.</p> -->
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>