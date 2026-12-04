<?php
// Products page
include "includes/db.php";
$page_title = "محصولات";
include "includes/header.php";
// Read all products from the database
$result = mysqli_query($conn, "SELECT * FROM products");
?>
<section class="container section">
    <h1 class="section-title">محصولات</h1>
    <div class="product-grid">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <?php include "includes/product_card.php"; ?>
        <?php } ?>
    </div>
</section>
<?php include "includes/footer.php"; ?>
