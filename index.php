<?php
// Home page
include "includes/db.php";
$page_title = "خانه";
include "includes/header.php";
?>
<!-- Banner -->
<section class="hero">
    <div class="container">
        <h1>هنر ایران، در خانه شما</h1>
        <p>آثار دست‌ساز هنرمندان ایرانی را از سفال و فرش تا مینیاتور و خاتم‌کاری ببینید.</p>
        <a href="products.php" class="btn btn-gold">مشاهده محصولات</a>
    </div>
</section>

<!-- Introduction -->
<section class="container section">
    <h2 class="section-title">صنایع‌دستی ایران</h2>
    <p class="section-text">صنایع‌دستی ایران حاصل قرن‌ها هنر، صبر و ذوق مردمی است که زیبایی را در زندگی روزمره جا داده‌اند. هر اثر، داستانی از شهر و دیاری است که در آن ساخته شده است.</p>
</section>

<!-- Products read from the database -->
<section class="container section">
    <h2 class="section-title">محصولات ما</h2>
    <?php $result = mysqli_query($conn, "SELECT * FROM products"); ?>
    <div class="product-grid">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <?php include "includes/product_card.php"; ?>
        <?php } ?>
    </div>
</section>
<?php include "includes/footer.php"; ?>
