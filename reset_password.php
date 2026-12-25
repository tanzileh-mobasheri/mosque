
<?php

session_start();
include "config.php";


// اگر کاربر از مرحله بازیابی وارد نشده باشد
if (!isset($_SESSION['reset_user_id'])) {

    header("Location: forgot_password.php");
    exit();

}


$message = "";
$messageColor = "red";


// =========================
// تغییر رمز عبور
// =========================

if (isset($_POST['reset_password'])) {

    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];


    // بررسی یکسان بودن رمزها
    if ($password != $confirmPassword) {

        $message = "رمز عبور و تکرار رمز عبور یکسان نیستند.";

    }

    // بررسی خالی نبودن رمز
    elseif (empty($password)) {

        $message = "لطفاً رمز عبور جدید را وارد کنید.";

    }

    else {

        // رمزگذاری رمز جدید
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        // شناسه کاربری که باید رمز آن تغییر کند
        $user_id = $_SESSION['reset_user_id'];


        // تغییر رمز در دیتابیس
        $sql = "UPDATE users
                SET password='$hashedPassword'
                WHERE id='$user_id'";


        if (mysqli_query($conn, $sql)) {

            // حذف Session مربوط به بازیابی رمز
            unset($_SESSION['reset_user_id']);


            // انتقال به صفحه ورود
            header("Location: login.php?reset=success");
            exit();

        } else {

            $message = "خطا در تغییر رمز عبور: "
                     . mysqli_error($conn);

        }

    }

}

?>


<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        تعیین رمز عبور جدید
    </title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<div class="login-box">


    <h2>
        تعیین رمز عبور جدید
    </h2>


    <p>
        لطفاً رمز عبور جدید خود را وارد کنید.
    </p>


    <?php

    if ($message != "") {

        echo "<p style='color:$messageColor;'>$message</p>";

    }

    ?>


    <form method="post">


        <label>
            رمز عبور جدید
        </label>

        <input
            type="password"
            name="password"
            placeholder="رمز عبور جدید"
            required
        >


        <label>
            تکرار رمز عبور جدید
        </label>

        <input
            type="password"
            name="confirm_password"
            placeholder="تکرار رمز عبور جدید"
            required
        >


        <button
            type="submit"
            name="reset_password"
            class="btn"
        >

            تغییر رمز عبور

        </button>


    </form>


    <p>

        <a href="login.php">
            بازگشت به صفحه ورود
        </a>

    </p>


</div>


</body>

</html>
```
