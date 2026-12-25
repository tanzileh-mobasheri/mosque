<?php

session_start();
include "config.php";

// فقط مدیر اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// دریافت اطلاعات مدیر
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id='$user_id' AND role='admin'";
$result = mysqli_query($conn, $sql);

$admin = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>پنل مدیریت</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">

    <div class="header-content">

        <h1>پنل مدیریت سامانه</h1>

        <nav>

            <a href="index.php">صفحه اصلی</a> |

            <a href="admin_panel.php">پنل مدیریت</a> |

            <a href="logout.php">خروج</a>

        </nav>

    </div>

</header>


<main>

    <h2>
        خوش آمدید
        <?php echo $admin['full_name']; ?>
        عزیز🌷
    </h2>

    <p>
        به پنل مدیریت سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد خوش آمدید.
    </p>


    <div class="cards">


        <!-- مدیریت کاربران -->

        <div class="card">

            <h3>👥 مدیریت کاربران</h3>

            <p>
                مشاهده و مدیریت کاربران ثبت‌نام‌شده در سامانه.
            </p>

            <a href="admin_users.php" class="btn">
                مدیریت کاربران
            </a>

        </div>


        <!-- مدیریت کلاس‌ها -->

        <div class="card">

            <h3>📚 مدیریت کلاس‌ها</h3>

            <p>
                افزودن، ویرایش و مدیریت کلاس‌ها و دوره‌های فرهنگی.
            </p>

            <a href="admin_classes.php" class="btn">
                مدیریت کلاس‌ها
            </a>

        </div>


        <!-- مدیریت ثبت‌نام‌ها -->

        <div class="card">

            <h3>📝 ثبت‌نام‌ها</h3>

            <p>
                مشاهده فهرست ثبت‌نام کاربران در کلاس‌ها.
            </p>

            <a href="admin_registrations.php" class="btn">
                مشاهده ثبت‌نام‌ها
            </a>

        </div>


        <!-- مدیریت اطلاعیه‌ها -->

        <div class="card">

            <h3>📢 اطلاعیه‌ها</h3>

            <p>
                مدیریت اطلاعیه‌ها و اخبار سامانه.
            </p>

            <a href="admin_announcements.php" class="btn">
                مدیریت اطلاعیه‌ها
            </a>

        </div>


        <!-- در مسیر ظهور با قرآن -->

        <div class="card">

            <h3>🌿 در مسیر ظهور با قرآن</h3>

            <p>
                ثبت، ویرایش و مدیریت پرسش‌ها و مطالب قرآنی و مهدوی.
            </p>

            <a href="admin_quiz.php" class="btn">
                مدیریت مطالب
            </a>

        </div>


        <!-- گزارش‌ها -->

        <div class="card">

            <h3>📊 گزارش‌ها</h3>

            <p>
                مشاهده گزارش‌های مربوط به کاربران، کلاس‌ها و ثبت‌نام‌ها.
            </p>

            <a href="admin_reports.php" class="btn">
                مشاهده گزارش‌ها
            </a>

        </div>


    </div>


    <section class="about">

        <h2>دسترسی سریع</h2>

        <p>
            مدیر سامانه می‌تواند کاربران، کلاس‌ها، ثبت‌نام‌ها،
            اطلاعیه‌ها، مطالب قرآنی و مهدوی و گزارش‌های سامانه را مدیریت کند.
        </p>

    </section>

</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>