<?php
// Login page
include "includes/db.php";
$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    // Find the user by email (prepared statement)
    $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $user_id, $user_name, $user_hash);
    // Check the password and remember the user in the session
    if (mysqli_stmt_fetch($stmt) && password_verify($password, $user_hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $user_name;
    if (isset($_GET['add']) && intval($_GET['add']) > 0) {
        $product_id = intval($_GET['add']);
        header("Location: cart.php?add=" . $product_id);
    } elseif (isset($_GET['need'])) {
        header("Location: cart.php");
    } else {
        header("Location: index.php");
    }
    exit;
    } else {
        $error = "ایمیل یا رمز عبور اشتباه است.";
    }
}

$page_title = "ورود";
include "includes/header.php";
?>
<section class="container section">
    <div class="form-box">
        <h1 class="section-title">ورود به حساب کاربری</h1>
        <?php if (isset($_GET['registered'])) { ?>
            <p class="message success">ثبت‌نام انجام شد. اکنون وارد شوید.</p>
        <?php } ?>
        <?php if (isset($_GET['need'])) { ?>
            <p class="message info">برای استفاده از سبد خرید لازم است وارد حساب کاربری خود بشوید.</p>
        <?php } ?>
        <?php if ($error != "") { ?>
            <p class="message error"><?php echo $error; ?></p>
        <?php } ?>
        <form method="post">
            <label>ایمیل</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <label>رمز عبور</label>
            <input type="password" name="password">
            <button type="submit" class="btn btn-gold">ورود</button>
        </form>
        <p class="form-link">حساب کاربری ندارید؟ <a href="register.php">ثبت‌نام کنید</a></p>
    </div>
</section>
<?php include "includes/footer.php"; ?>
