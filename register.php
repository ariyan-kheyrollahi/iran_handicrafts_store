<?php
// Sign up page
include "includes/db.php";
$error = "";
$name = "";
$email = "";

// Run when the form is sent
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Check the inputs
    if ($name == "" || $email == "" || $password == "") {
        $error = "لطفاً همه فیلدها را پر کنید.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "ایمیل واردشده معتبر نیست.";
    } elseif (strlen($password) < 6) {
        $error = "رمز عبور باید حداقل ۶ کاراکتر باشد.";
    } elseif ($password != $confirm) {
        $error = "رمز عبور و تکرار آن یکی نیست.";
    } else {
        // Check that the email is not already used (prepared statement)
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "این ایمیل قبلاً ثبت شده است.";
        } else {
            // Save the new user with an encrypted password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "sss", $name, $email, $hash);
            mysqli_stmt_execute($stmt2);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}

$page_title = "ثبت‌نام";
include "includes/header.php";
?>
<section class="container section">
    <div class="form-box">
        <h1 class="section-title">ثبت‌نام</h1>
        <?php if ($error != "") { ?>
            <p class="message error"><?php echo $error; ?></p>
        <?php } ?>
        <form method="post">
            <label>نام و نام خانوادگی</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <label>ایمیل</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <label>رمز عبور</label>
            <input type="password" name="password">
            <label>تکرار رمز عبور</label>
            <input type="password" name="confirm">
            <button type="submit" class="btn btn-gold">ثبت‌نام</button>
        </form>
        <p class="form-link">قبلاً ثبت‌نام کرده‌اید؟ <a href="login.php">وارد شوید</a></p>
    </div>
</section>
<?php include "includes/footer.php"; ?>
