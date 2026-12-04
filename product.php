<?php
// Product details page
include "includes/db.php";
$page_title = "جزئیات محصول";
include "includes/header.php";

// Get the product number from the address as a safe integer
$id = 0;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}

// Read this product from the database
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);
?>
<section class="container section">
    <!-- Show the product if it was found -->
    <?php if ($product) { ?>
        <div class="product-detail">
            <?php if ($product['image'] != "" && file_exists("images/" . $product['image'])) { ?>
                <img src="images/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php } else { ?>
                <div class="no-image">تصویر محصول</div>
            <?php } ?>
            <div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="price"><?php echo number_format($product['price']); ?> تومان</p>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
                <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-gold">افزودن به سبد خرید</a>
            </div>
        </div>
    <?php } else { ?>
        <p class="section-text">این محصول پیدا نشد.</p>
        <p class="section-text"><a href="products.php" class="btn">بازگشت به محصولات</a></p>
    <?php } ?>
</section>
<?php include "includes/footer.php"; ?>
