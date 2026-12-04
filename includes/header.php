<?php
// Count the items in the cart to show in the menu
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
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
        <a href="index.php" class="logo">✦ صنایع‌دستی ایران</a>
        <nav class="main-nav">
            <a href="index.php">خانه</a>
            <a href="products.php">محصولات</a>
            <a href="about.php">درباره ما</a>
            <a href="cart.php">سبد خرید (<?php echo $cart_count; ?>)</a>
            <!-- Show the user name and logout, or the login and register links -->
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
