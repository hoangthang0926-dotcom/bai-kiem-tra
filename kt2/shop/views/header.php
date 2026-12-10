<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa hàng đơn giản - Giỏ hàng & Đặt hàng (MVC + PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Mini Shop MVC</a>
        <span class="badge bg-primary fs-6 cart-badge-animate">
            Giỏ hàng: <?= (int) ($cartCount ?? 0) ?> sản phẩm
        </span>
    </div>
</nav>
<main class="container pb-5">