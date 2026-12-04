<?php
include "includes/db.php";

// کاربر باید وارد حسابش شده باشد
if (!isset($_SESSION['user_id'])) {
    $add = isset($_GET['add']) ? intval($_GET['add']) : 0;
    header("Location: login.php?need=login&add=" . $add);
    exit;
}

$user_id = intval($_SESSION['user_id']);

// افزودن محصول به سبد خرید
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);

    $check = mysqli_query($conn, "SELECT id FROM products WHERE id = $product_id");

    if (mysqli_num_rows($check) == 1) {
        mysqli_query($conn, "
            INSERT INTO cart_items (user_id, product_id, quantity)
            VALUES ($user_id, $product_id, 1)
            ON DUPLICATE KEY UPDATE quantity = quantity + 1
        ");
    }

    header("Location: cart.php");
    exit;
}

// حذف محصول از سبد خرید
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);

    mysqli_query($conn, "
        DELETE FROM cart_items
        WHERE user_id = $user_id AND product_id = $product_id
    ");

    header("Location: cart.php");
    exit;
}

$page_title = "سبد خرید";
include "includes/header.php";

// دریافت محصولات انتخاب شده توسط همین کاربر
$result = mysqli_query($conn, "
    SELECT products.*, cart_items.quantity
    FROM cart_items
    INNER JOIN products ON cart_items.product_id = products.id
    WHERE cart_items.user_id = $user_id
");

$total = 0;
?>

<section class="container section">
    <h1 class="section-title">سبد خرید</h1>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <p class="section-text">سبد خرید شما خالی است.</p>
        <p class="section-text">
            <a href="products.php" class="btn">مشاهده محصولات</a>
        </p>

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

                <?php while ($product = mysqli_fetch_assoc($result)) { ?>

                    <?php
                    $sum = $product['price'] * $product['quantity'];
                    $total = $total + $sum;
                    ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </td>

                        <td>
                            <?php echo number_format($product['price']); ?> تومان
                        </td>

                        <td>
                            <?php echo $product['quantity']; ?>
                        </td>

                        <td>
                            <?php echo number_format($sum); ?> تومان
                        </td>

                        <td>
                            <a href="cart.php?remove=<?php echo $product['id']; ?>"
                               class="remove-link">حذف</a>
                        </td>
                    </tr>

                <?php } ?>

            </table>
        </div>

        <p class="total">
            مجموع کل: <?php echo number_format($total); ?> تومان
        </p>

        <p class="section-text">
            <a href="products.php" class="btn">بازگشت به صفحه محصولات</a>
        </p>

    <?php } ?>

</section>

<?php include "includes/footer.php"; ?>