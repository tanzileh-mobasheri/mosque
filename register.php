<?php

session_start();
include "config.php";

$message = "";
$messageColor = "red";


if (isset($_POST['register'])) {

    // دریافت اطلاعات فرم
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $nationalCode = trim($_POST['national_code']);
    $phone = trim($_POST['phone']);
    $gender = trim($_POST['gender']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];


    // بررسی یکسان بودن رمز عبور
    if ($password != $confirmPassword) {

        $message = "رمز عبور و تکرار رمز عبور یکسان نیستند.";

    }


    // بررسی شماره موبایل
    elseif (!preg_match('/^09[0-9]{9}$/', $phone)) {

        $message = "شماره موبایل باید ۱۱ رقم باشد و با 09 شروع شود.";

    }


    // بررسی کد ملی
    elseif (!preg_match('/^[0-9]{10}$/', $nationalCode)) {

        $message = "کد ملی باید دقیقاً ۱۰ رقم باشد.";

    }


    else {

        // بررسی تکراری نبودن کد ملی
        $check = "SELECT *
                  FROM users
                  WHERE national_code='$nationalCode'";

        $result = mysqli_query($conn, $check);


        if (mysqli_num_rows($result) > 0) {

            $message = "این کد ملی قبلاً در سامانه ثبت شده است.";

        }


        else {

            // رمزگذاری رمز عبور
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // ثبت کاربر
            $sql = "INSERT INTO users
                    (full_name, password, phone, gender, role, status, national_code)

                    VALUES
                    ('$firstName $lastName',
                     '$hashedPassword',
                     '$phone',
                     '$gender',
                     'user',
                     1,
                     '$nationalCode')";


            if (mysqli_query($conn, $sql)) {

                // گرفتن شناسه کاربر جدید
                $new_user_id = mysqli_insert_id($conn);


                // ایجاد جلسه کاربر
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['role'] = 'user';
                $_SESSION['full_name'] = $firstName . " " . $lastName;


                // انتقال به پنل کاربر
                header("Location: user_panel.php");
                exit();

            }


            else {

                $message = "خطا در ثبت اطلاعات: "
                         . mysqli_error($conn);

            }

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

    <title>ثبت‌نام در سامانه</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>


<div class="login-box">


    <h2>
        ثبت‌نام در سامانه
    </h2>


    <?php

    if ($message != "") {

        echo "<p style='color:$messageColor;'>$message</p>";

    }

    ?>


    <form method="post">


        <!-- نام -->

        <label>
            نام
        </label>

        <input
            type="text"
            name="first_name"
            placeholder="نام خود را وارد کنید"
            required
        >


        <!-- نام خانوادگی -->

        <label>
            نام خانوادگی
        </label>

        <input
            type="text"
            name="last_name"
            placeholder="نام خانوادگی خود را وارد کنید"
            required
        >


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
            pattern="09[0-9]{9}"
            maxlength="11"
            minlength="11"
            inputmode="numeric"
            required
        >

        <!-- جنسیت -->

        <label>
                 جنسیت
        </label>

        <select name="gender" required>

             <option value="">
                 جنسیت خود را انتخاب کنید
             </option>

             <option value="زن">
                 زن
             </option>

             <option value="مرد">
                 مرد
             </option>

        </select>


        <!-- رمز عبور -->

        <label>
            رمز عبور
        </label>

        <input
            type="password"
            name="password"
            placeholder="رمز عبور خود را وارد کنید"
            required
        >


        <!-- تکرار رمز -->

        <label>
            تکرار رمز عبور
        </label>

        <input
            type="password"
            name="confirm_password"
            placeholder="رمز عبور را دوباره وارد کنید"
            required
        >


        <button
            type="submit"
            name="register"
            class="btn"
        >

            ثبت‌نام

        </button>


    </form>


    <p>

        قبلاً ثبت‌نام کرده‌اید؟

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

