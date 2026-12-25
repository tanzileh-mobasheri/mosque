
<?php

session_start();
include "config.php";

$message = "";
$messageColor = "red";


// =========================
// بررسی کد ملی و شماره موبایل
// =========================

if (isset($_POST['check_user'])) {

    // دریافت اطلاعات فرم
    $nationalCode = trim($_POST['national_code']);
    $phone = trim($_POST['phone']);


    // =========================
    // بررسی کد ملی
    // =========================

    if (!preg_match('/^[0-9]{10}$/', $nationalCode)) {

        $message = "کد ملی باید دقیقاً ۱۰ رقم باشد.";

    }


    // =========================
    // بررسی شماره موبایل
    // =========================

    elseif (!preg_match('/^09[0-9]{9}$/', $phone)) {

        $message = "شماره موبایل باید ۱۱ رقم باشد و با 09 شروع شود.";

    }


    else {

        // =========================
        // پیدا کردن کاربر
        // =========================

        $sql = "SELECT id
                FROM users
                WHERE national_code='$nationalCode'
                AND phone='$phone'";


        $result = mysqli_query($conn, $sql);


        // =========================
        // اگر کاربر پیدا شد
        // =========================

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);


            // ذخیره شناسه کاربر برای مرحله بعد
            $_SESSION['reset_user_id'] = $user['id'];


            // رفتن به صفحه تعیین رمز جدید
            header("Location: reset_password.php");
            exit();


        } else {

            // اطلاعات اشتباه است
            $message = "کد ملی یا شماره موبایل صحیح نیست.";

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
        بازیابی رمز عبور
    </title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<div class="login-box">


    <h2>
        بازیابی رمز عبور
    </h2>


    <p>
        برای بازیابی رمز عبور، کد ملی و شماره موبایل ثبت‌شده خود را وارد کنید.
    </p>


    <?php

    if ($message != "") {

        echo "<p style='color:$messageColor;'>$message</p>";

    }

    ?>


    <form method="post">


        <!-- کد ملی -->

        <label>
            کد ملی
        </label>


        <input
            type="text"
            name="national_code"
            placeholder="کد ملی ۱۰ رقمی"
            maxlength="10"
            minlength="10"
            pattern="[0-9]{10}"
            inputmode="numeric"
            required
        >


        <!-- شماره موبایل -->

        <label>
            شماره موبایل
        </label>


        <input
            type="tel"
            name="phone"
            placeholder="مثلاً 09123456789"
            maxlength="11"
            minlength="11"
            pattern="09[0-9]{9}"
            inputmode="numeric"
            required
        >


        <button
            type="submit"
            name="check_user"
            class="btn"
        >

            ادامه

        </button>


    </form>


    <p>

        رمز عبور را به خاطر آوردید؟

        <a href="login.php">
            ورود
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
```
