<?php

include "config.php";
require_once __DIR__ . "/jalali.php";


// =========================
// دریافت اطلاعیه‌ها از دیتابیس
// =========================

$sql = "SELECT *
        FROM announcements
        ORDER BY id DESC";

$result = mysqli_query(
    $conn,
    $sql
);

?>

<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        اطلاعیه‌ها
    </title>


    <link rel="stylesheet"
          href="style.css">


    <style>

        /* =========================
           متن قالب‌بندی‌شده اطلاعیه
           ========================= */

        .announcement-content {

            direction: rtl;

            text-align: right;

            line-height: 2;

            margin-top: 10px;

        }


        .announcement-content p {

            margin: 8px 0;

        }


        .announcement-content ul,
        .announcement-content ol {

            padding-right: 30px;

            margin-top: 8px;

            margin-bottom: 8px;

        }


        .announcement-content a {

            text-decoration: underline;

        }


        /* =========================
           تاریخ اطلاعیه
           ========================= */

        .announcement-date {

            display: block;

            margin-top: 15px;

            font-size: 14px;

        }

    </style>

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
            اطلاعیه‌ها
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

            <a href="about.php">
                درباره ما
            </a>

        </nav>

    </div>

</header>


<main>


    <h2>
        آخرین اطلاعیه‌ها
    </h2>


    <div class="cards">


        <?php

        if (mysqli_num_rows($result) > 0) {

            while (
                $row =
                mysqli_fetch_assoc($result)
            ) {

        ?>


        <div class="card">


            <!-- =========================
                 عنوان اطلاعیه
                 ========================= -->

            <h3>

                📢

                <?php

                    echo htmlspecialchars(
                        $row['title']
                    );

                ?>

            </h3>


            <!-- =========================
                 متن اطلاعیه
                 ========================= -->

            <div class="announcement-content">

                <?php

                    /*
                     * متن توسط ویرایشگر ذخیره شده
                     * و شامل HTML مربوط به
                     * Bold، رنگ، اندازه، لیست
                     * و تراز متن است.
                     */

                    echo $row['content'];

                ?>

            </div>


            <!-- =========================
                 تاریخ ثبت شمسی
                 ========================= -->

            <small class="announcement-date">

                📅 تاریخ ثبت:

                <?php

                    echo jalali_date(
                        $row['created_at']
                    );

                ?>

            </small>


        </div>


        <?php

            }

        } else {

        ?>


        <div class="card">

            <h3>
                📢 اطلاعیه‌ای وجود ندارد
            </h3>

            <p>

                در حال حاضر اطلاعیه جدیدی ثبت نشده است.

            </p>

        </div>


        <?php

        }

        ?>


    </div>


</main>


<footer>

    <p>

        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد

    </p>

</footer>


</body>

</html>

