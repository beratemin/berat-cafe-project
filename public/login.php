<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $message = "E-posta ve şifre gerekli.";
    } else {
        try {
            $db = getDbConnection();

            $stmt = $db->prepare("SELECT id, full_name, email, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];
                $_SESSION["user_email"] = $user["email"];

                header("Location: index.php");
                exit;
            }

            $message = "E-posta veya şifre hatalı.";

        } catch (Throwable $e) {
            $message = "Giriş sırasında hata oluştu.";
        }
    }
}
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - Berat Cafe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main class="auth-page">
    <form class="auth-card" method="POST">
        <h1>Giriş Yap</h1>
        <p>Hesabına giriş yap ve siparişe devam et.</p>

        <?php if ($message): ?>
            <div class="auth-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <input type="email" name="email" placeholder="E-posta" required>
        <input type="password" name="password" placeholder="Şifre" required>

        <button type="submit">Giriş Yap</button>

        <a href="register.php">Hesabın yok mu? Kayıt ol</a>
        <a href="index.php">Ana sayfaya dön</a>
    </form>
</main>

</body>
</html>