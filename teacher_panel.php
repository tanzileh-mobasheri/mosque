
<?php

session_start();
include "config.php";

// فقط مربی اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// دریافت اطلاعات مربی
$sql = "SELECT *
        FROM users
        WHERE id='$user_id'
        AND role='teacher'";

$result = mysqli_query($conn, $sql);

$teacher = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>پنل مربی</title>

    <link rel="stylesheet"
          href="style.css">

</head>

<body>


<header>

    <img
        src="images/head.jpg"
        alt="تصویر مسجد"
        class="header-image"
    >

    <div class="header-content">

        <h1>
            👩‍🏫 پنل مربی
        </h1>

        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="teacher_panel.php">
                پنل مربی
            </a>

            |

            <a href="announcements.php">
                اطلاعیه‌ها
            </a>

            |

            <a href="logout.php">
                خروج
            </a>

        </nav>

    </div>

</header>


<main>


    <h2>

        خوش آمدید استاد محترم

        <?php echo htmlspecialchars($teacher['full_name']); ?>

        🌷

    </h2>


    <p>
        به پنل مربی سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد خوش آمدید.
    </p>


    <div class="cards">


        <!-- کلاس‌هایی که مربی تدریس می‌کند -->

        <div class="card">

            <h3>
                📚 کلاس‌های من
            </h3>

            <p>
                مشاهده کلاس‌هایی که مسئولیت تدریس آن‌ها را بر عهده دارید.
            </p>

            <a
                href="teacher_classes.php"
                class="btn"
            >
                مشاهده کلاس‌ها
            </a>

        </div>


        <!-- هنرجویان -->

        <div class="card">

            <h3>
                👥 هنرجویان
            </h3>

            <p>
                مشاهده فهرست هنرجویان ثبت‌نام‌شده در کلاس‌های شما.
            </p>

            <a
                href="teacher_students.php"
                class="btn"
            >
                مشاهده هنرجویان
            </a>

        </div>


        <!-- کلاس‌هایی که خود مربی به عنوان هنرجو ثبت‌نام کرده -->

        <div class="card">

            <h3>
                🎓 کلاس‌های ثبت‌نام‌شده من
            </h3>

            <p>
                مشاهده کلاس‌هایی که شما به عنوان هنرجو در آن‌ها ثبت‌نام کرده‌اید.
            </p>

            <a
                href="my-classes.php"
                class="btn"
            >
                مشاهده کلاس‌های ثبت‌نام‌شده
            </a>

        </div>


        <!-- اطلاعیه‌ها -->

        <div class="card">

            <h3>
                📢 اطلاعیه‌های مسجد
            </h3>

            <p>
                مشاهده آخرین اطلاعیه‌ها و اخبار مسجد.
            </p>

            <a
                href="announcements.php"
                class="btn"
            >
                مشاهده اطلاعیه‌ها
            </a>

        </div>


    </div>


    <section class="about">

        <h2>
            دسترسی سریع
        </h2>

        <p>
            از این بخش می‌توانید کلاس‌های تحت تدریس خود،
            هنرجویان، کلاس‌های ثبت‌نام‌شده و اطلاعیه‌های مسجد را مشاهده کنید.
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
