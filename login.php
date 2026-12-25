<?php

session_start();
include "config.php";

$message = "";
$messageColor = "red";


// اگر صفحه ورود به صورت مستقیم باز شد، سشن قبلی پاک شود
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    unset($_SESSION['user_id']);
    unset($_SESSION['role']);
    unset($_SESSION['full_name']);

}


if (isset($_POST['login'])) {

    // دریافت اطلاعات فرم
    $nationalCode = trim($_POST['national_code']);
    $password = $_POST['password'];


    // بررسی کد ملی
    if (!preg_match('/^[0-9]{10}$/', $nationalCode)) {

        $message = "کد ملی باید دقیقاً ۱۰ رقم باشد.";

    } else {

        // پیدا کردن کاربر بر اساس کد ملی
        $sql = "SELECT *
                FROM users
                WHERE national_code='$nationalCode'";

        $result = mysqli_query($conn, $sql);


        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);


            // بررسی رمز عبور
            if (password_verify($password, $user['password'])) {

                // بررسی فعال بودن حساب
                if ($user['status'] == 0) {

                    $message = "حساب کاربری شما غیرفعال است. لطفاً با مدیر سامانه تماس بگیرید.";

                } else {

                    // ایجاد Session جدید
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['full_name'] = $user['full_name'];


                    // انتقال بر اساس نقش
                    if ($user['role'] == 'admin') {

                        header("Location: admin_panel.php");

                    } elseif ($user['role'] == 'teacher') {

                        header("Location: teacher_panel.php");

                    } else {

                        header("Location: user_panel.php");

                    }

                    exit();

                }

            } else {

                $message = "کد ملی یا رمز عبور اشتباه است.";

            }

        } else {

            $message = "کد ملی یا رمز عبور اشتباه است.";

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

    <title>ورود به سامانه</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<div class="login-box">


    <h2>
        ورود به سامانه
    </h2>


    <?php

    if ($message != "") {

        echo "<p style='color:$messageColor;'>$message</p>";

    }

    ?>


    <form method="post">


        <label>
            کد ملی
        </label>

        <input
            type="text"
            name="national_code"
            placeholder="کد ملی خود را وارد کنید"
            maxlength="10"
            minlength="10"
            pattern="[0-9]{10}"
            inputmode="numeric"
            required
        >


        <label>
            رمز عبور
        </label>

        <input
            type="password"
            name="password"
            placeholder="رمز عبور خود را وارد کنید"
            required
        >


        <button
            type="submit"
            name="login"
            class="btn"
        >
            ورود
        </button>


    </form>


    <p style="text-align:center;">

        <a href="forgot_password.php">
            🔑 رمز عبور را فراموش کرده‌اید؟
        </a>

    </p>


    <p>

        حساب کاربری ندارید؟

        <a href="register.php">
            ثبت‌نام
        </a>

    </p>


    <div class="back-home">

        <a href="index.php">
            🏠 بازگشت به صفحه اصلی
        </a>

    </div>


</div>


</body>

</html>