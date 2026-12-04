<!-- One product card (uses $row from the loop that includes this file) -->
<div class="product-card">
    <!-- Show the image only if its file exists -->
    <?php if ($row['image'] != "" && file_exists("images/" . $row['image'])) { ?>
        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
    <?php } else { ?>
        <div class="no-image">تصویر محصول</div>
    <?php } ?>
    <div class="product-info">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p class="short-text"><?php echo htmlspecialchars($row['short_description']); ?></p>
        <p class="price"><?php echo number_format($row['price']); ?> تومان</p>
        <a href="product.php?id=<?php echo $row['id']; ?>" class="btn">مشاهده جزئیات</a>
    </div>
</div>
