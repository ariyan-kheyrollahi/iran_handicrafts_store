<?php
// Count the items in the logged-in user's cart
$cart_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);

    $count_result = mysqli_query($conn, "
        SELECT SUM(quantity) AS total
        FROM cart_items
        WHERE user_id = $user_id
    ");

    $count_data = mysqli_fetch_assoc($count_result);
    $cart_count = $count_data['total'] ?? 0;
}
?>
<!-- Top of every page: head, header and main menu -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | صنایع‌دستی ایران</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <span class="logo-mark">✦</span>
            <span>صنایع‌دستی ایران</span>
        </a>

        <nav class="main-nav">
            <a href="index.php">خانه</a>
            <a href="products.php">محصولات</a>
            <a href="about.php">درباره ما</a>
            <a href="cart.php" class="cart-link">سبد خرید <span class="cart-count"><?php echo $cart_count; ?></span></a>

            <?php if (isset($_SESSION['user_id'])) { ?>
                <span class="user-name">سلام، <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php">خروج</a>
            <?php } else { ?>
                <a href="login.php">ورود</a>
                <a href="register.php" class="nav-button">ثبت‌نام</a>
            <?php } ?>
        </nav>
    </div>
</header>
<main>