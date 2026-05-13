<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($fullName === "" || $email === "" || $password === "") {
        $message = "Tüm alanları doldurun.";
    } else {
        try {
            $db = getDbConnection();

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare(
                "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $fullName, $email, $hashedPassword);
            $stmt->execute();

            header("Location: login.php");
            exit;

        } catch (Throwable $e) {
            $message = "Bu e-posta zaten kayıtlı olabilir.";
        }
    }
}
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Berat Cafe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main class="auth-page">
    <form class="auth-card" method="POST">
        <h1>Kayıt Ol</h1>
        <p>Berat Cafe hesabını oluştur.</p>

        <?php if ($message): ?>
            <div class="auth-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <input type="text" name="full_name" placeholder="Ad Soyad" required>
        <input type="email" name="email" placeholder="E-posta" required>
        <input type="password" name="password" placeholder="Şifre" required>

        <button type="submit">Kayıt Ol</button>

        <a href="login.php">Zaten hesabın var mı? Giriş yap</a>
        <a href="index.php">Ana sayfaya dön</a>
    </form>
</main>

</body>
</html>