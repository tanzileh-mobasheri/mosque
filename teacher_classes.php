<?php

session_start();
include "config.php";

// فقط مربی اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];


// =========================
// دریافت اطلاعات مربی
// =========================

$sql_teacher = "SELECT *
                FROM users
                WHERE id = '$user_id'
                AND role = 'teacher'";

$result_teacher = mysqli_query($conn, $sql_teacher);

if (!$result_teacher || mysqli_num_rows($result_teacher) == 0) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$teacher = mysqli_fetch_assoc($result_teacher);


// =========================
// دریافت کلاس‌های این مربی
// =========================

$sql_classes = "SELECT *
                FROM classes
                WHERE teacher_id = '$user_id'
                ORDER BY id DESC";

$result_classes = mysqli_query($conn, $sql_classes);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>کلاس‌های من</title>

    <link rel="stylesheet"
          href="style.css">

</head>


<body>


<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">

    <div class="header-content">

        <h1>
            📚 کلاس‌های من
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

        کلاس‌های استاد
        <?php echo htmlspecialchars($teacher['full_name']); ?>

    </h2>


    <p>
        در این بخش کلاس‌هایی که مسئولیت تدریس آن‌ها را بر عهده دارید نمایش داده می‌شود.
    </p>


    <div class="cards">


        <?php

        if ($result_classes && mysqli_num_rows($result_classes) > 0) {

            while ($row = mysqli_fetch_assoc($result_classes)) {

        ?>

        <div class="card">

            <h3>
                <?php echo htmlspecialchars($row['title']); ?>
            </h3>


            <p>

                <strong>
                    مربی:
                </strong>

                <?php echo htmlspecialchars($row['teacher']); ?>

            </p>


            <p>

                <strong>
                    زمان:
                </strong>

                <?php echo htmlspecialchars($row['time']); ?>

            </p>


            <p>

                <strong>
                    ظرفیت:
                </strong>

                <?php echo htmlspecialchars($row['capacity']); ?>

            </p>


            <p>

                <strong>
                    شهریه:
                </strong>

                <?php echo htmlspecialchars($row['price']); ?>

                تومان

            </p>


            <p>

                <strong>
                    تاریخ شروع:
                </strong>

                <?php echo htmlspecialchars($row['start_date']); ?>

            </p>


            <?php if (!empty($row['end_date'])) { ?>

            <p>

                <strong>
                    تاریخ پایان:
                </strong>

                <?php echo htmlspecialchars($row['end_date']); ?>

            </p>

            <?php } ?>


            <p>

                <strong>
                    وضعیت:
                </strong>

                <?php echo htmlspecialchars($row['status']); ?>

            </p>

        </div>


        <?php

            }

        } else {

        ?>

        <div class="card">

            <h3>
                📚 کلاسی پیدا نشد
            </h3>

            <p>
                در حال حاضر هیچ کلاسی برای شما به عنوان مربی ثبت نشده است.
            </p>

            <p>
                اگر مدیر برای شما کلاس تعیین کرده است،
                باید شناسه مربی کلاس با حساب کاربری شما یکسان باشد.
            </p>

        </div>

        <?php

        }

        ?>

    </div>


    <br>


    <a href="teacher_panel.php"
       class="btn">

        بازگشت به پنل مربی

    </a>


</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>
```
