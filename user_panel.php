<?php

session_start();
include "config.php";


// ==========================================
// اگر کاربر وارد نشده باشد
// ==========================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$user_id = $_SESSION['user_id'];


// ==========================================
// دریافت تعداد پیام‌های خوانده‌نشده
// ==========================================

$sql_unread = "SELECT COUNT(*) AS unread_count
               FROM messages
               WHERE receiver_id = ?
               AND is_read = 0";

$stmt_unread = mysqli_prepare($conn, $sql_unread);

mysqli_stmt_bind_param(
    $stmt_unread,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt_unread);

$result_unread = mysqli_stmt_get_result($stmt_unread);

$unread_data = mysqli_fetch_assoc($result_unread);

$unread_count = $unread_data['unread_count'];

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>پنل کاربری</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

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
            پنل کاربری
        </h1>


        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="classes.php">
                کلاس‌ها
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

        خوش آمدید

        <?php echo htmlspecialchars($_SESSION['full_name']); ?>

        عزیز 🌷

    </h2>


    <p>

        به پنل کاربری سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد خوش آمدید.

    </p>


    <div class="cards">


        <!-- ========================================= -->
        <!-- کلاس‌های آموزشی -->
        <!-- ========================================= -->

        <div class="card">

            <h3>
                📚 کلاس‌های آموزشی
            </h3>

            <p>
                مشاهده کلاس‌ها و دوره‌های فعال مسجد
            </p>

            <a
                href="classes.php"
                class="btn"
            >

                مشاهده کلاس‌ها

            </a>

        </div>


        <!-- ========================================= -->
        <!-- کلاس‌های من -->
        <!-- ========================================= -->

        <div class="card">

            <h3>
                📝 کلاس‌های من
            </h3>

            <p>
                مشاهده کلاس‌هایی که در آن‌ها ثبت‌نام کرده‌اید
            </p>

            <a
                href="my-classes.php"
                class="btn"
            >

                کلاس‌های من

            </a>

        </div>


        <!-- ========================================= -->
        <!-- پیام‌ها -->
        <!-- ========================================= -->

        <div class="card">

            <h3>

                ✉️ پیام‌های من

                <?php

                if ($unread_count > 0) {

                    echo " 🔔";

                }

                ?>

            </h3>


            <p>

                <?php

                if ($unread_count > 0) {

                    echo "شما ";

                    echo "<strong>";
                    echo $unread_count;
                    echo "</strong>";

                    echo " پیام خوانده‌نشده دارید.";

                } else {

                    echo "مشاهده پیام‌های دریافتی از مربیان.";

                }

                ?>

            </p>


            <a
                href="messages.php"
                class="btn"
            >

                مشاهده پیام‌ها

            </a>

        </div>


        <!-- ========================================= -->
        <!-- اطلاعیه‌ها -->
        <!-- ========================================= -->

        <div class="card">

            <h3>
                📢 اطلاعیه‌ها
            </h3>

            <p>
                مشاهده آخرین اطلاعیه‌ها و اخبار مسجد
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

            از طریق گزینه‌های بالا می‌توانید کلاس‌های آموزشی،
            ثبت‌نام‌های خود، پیام‌های دریافتی و آخرین اطلاعیه‌های
            مسجد را مشاهده کنید.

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