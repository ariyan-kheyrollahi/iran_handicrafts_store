<?php
// Shopping cart page. The cart is saved in the session as: product number => quantity
include "includes/db.php";

// Only logged in users can use the cart
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?need=login");
    exit;
}

// Create an empty cart if there is none
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Add a product: cart.php?add=ID
if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    $check = mysqli_query($conn, "SELECT id FROM products WHERE id = $id");
    if (mysqli_num_rows($check) == 1) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = $_SESSION['cart'][$id] + 1;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }
    header("Location: cart.php");
    exit;
}

// Remove a product: cart.php?remove=ID
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

$page_title = "سبد خرید";
include "includes/header.php";
// Total price of the cart
$total = 0;
?>
<section class="container section">
    <h1 class="section-title">سبد خرید</h1>
    <?php if (count($_SESSION['cart']) == 0) { ?>
        <p class="section-text">سبد خرید شما خالی است.</p>
        <p class="section-text"><a href="products.php" class="btn">مشاهده محصولات</a></p>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>محصول</th>
                    <th>قیمت</th>
                    <th>تعداد</th>
                    <th>جمع</th>
                    <th>حذف</th>
                </tr>
                <!-- Show one row for each product in the cart and add its price to the total -->
                <?php foreach ($_SESSION['cart'] as $id => $quantity) { ?>
                    <?php $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id"); ?>
                    <?php $product = mysqli_fetch_assoc($result); ?>
                    <?php if ($product) { ?>
                        <?php $sum = $product['price'] * $quantity; ?>
                        <?php $total = $total + $sum; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo number_format($product['price']); ?> تومان</td>
                            <td><?php echo $quantity; ?></td>
                            <td><?php echo number_format($sum); ?> تومان</td>
                            <td><a href="cart.php?remove=<?php echo $id; ?>" class="remove-link">حذف</a></td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </table>
        </div>
        <p class="total">مجموع کل: <?php echo number_format($total); ?> تومان</p>
        <p class="section-text"><a href="products.php" class="btn">بازگشت به صفحه محصولات</a></p>
    <?php } ?>
</section>
<?php include "includes/footer.php"; ?>
