```php
<?php

session_start();
include "config.php";
require_once __DIR__ . "/jalali.php";


// ======================================
// بررسی ورود کاربر
// ======================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$user_id = (int) $_SESSION['user_id'];


// ======================================
// دریافت اطلاعات کاربر
// ======================================

$sql_user = "SELECT *
             FROM users
             WHERE id='$user_id'";

$result_user = mysqli_query($conn, $sql_user);

if (!$result_user || mysqli_num_rows($result_user) == 0) {

    session_destroy();

    header("Location: login.php");
    exit();

}

$user = mysqli_fetch_assoc($result_user);


// ======================================
// دریافت کلاس‌هایی که کاربر ثبت‌نام کرده
// ======================================

$sql = "SELECT
            registrations.id AS registration_id,
            registrations.status AS registration_status,
            registrations.created_at AS registration_date,

            classes.id,
            classes.title,
            classes.teacher,
            classes.time,
            classes.capacity,
            classes.price,
            classes.start_date,
            classes.end_date,
            classes.status

        FROM registrations

        INNER JOIN classes
            ON registrations.class_id = classes.id

        WHERE registrations.user_id = '$user_id'

        ORDER BY registrations.created_at DESC";


$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>کلاس‌های ثبت‌نام‌شده من</title>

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
            🎓 کلاس‌های ثبت‌نام‌شده من
        </h1>


        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <?php if ($user['role'] == 'teacher') { ?>

                <a href="teacher_panel.php">
                    پنل مربی
                </a>

            <?php } else { ?>

                <a href="user_panel.php">
                    پنل کاربری
                </a>

            <?php } ?>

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

        📚 کلاس‌هایی که

        <?php echo htmlspecialchars($user['full_name']); ?>

        در آن‌ها ثبت‌نام کرده است

    </h2>


    <p>

        در این بخش کلاس‌هایی نمایش داده می‌شوند که شما
        به عنوان هنرجو در آن‌ها ثبت‌نام کرده‌اید.

    </p>


    <div class="cards">


        <?php

        if ($result && mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

        ?>


        <div class="card">


            <h3>

                <?php echo htmlspecialchars($row['title']); ?>

            </h3>


            <p>

                <strong>
                    👩‍🏫 مربی:
                </strong>

                <?php echo htmlspecialchars($row['teacher']); ?>

            </p>


            <p>

                <strong>
                    🕐 زمان برگزاری:
                </strong>

                <?php echo htmlspecialchars($row['time']); ?>

            </p>


            <p>

                <strong>
                    👥 ظرفیت:
                </strong>

                <?php echo htmlspecialchars($row['capacity']); ?>

            </p>


            <p>

                <strong>
                    💰 شهریه:
                </strong>

                <?php echo htmlspecialchars($row['price']); ?>

                تومان

            </p>


            <p>

                <strong>
                    📅 تاریخ شروع:
                </strong>

                <?php

                echo jalali_date(
                    $row['start_date']
                );

                ?>

            </p>


            <?php if (!empty($row['end_date'])) { ?>

            <p>

                <strong>
                    📅 تاریخ پایان:
                </strong>

                <?php

                echo jalali_date(
                    $row['end_date']
                );

                ?>

            </p>

            <?php } ?>


            <p>

                <strong>
                    وضعیت کلاس:
                </strong>

                <?php echo htmlspecialchars($row['status']); ?>

            </p>


            <p>

                <strong>
                    وضعیت ثبت‌نام:
                </strong>

                <?php

                if (!empty($row['registration_status'])) {

                    echo htmlspecialchars(
                        $row['registration_status']
                    );

                } else {

                    echo "ثبت‌شده";

                }

                ?>

            </p>


            <p>

                <strong>
                    تاریخ ثبت‌نام:
                </strong>

                <?php

                echo jalali_date(
                    date(
                        'Y-m-d',
                        strtotime(
                            $row['registration_date']
                        )
                    )
                );

                ?>

            </p>


            <a
                href="course-details.php?id=<?php echo $row['id']; ?>"
                class="btn"
            >

                مشاهده جزئیات کلاس

            </a>


        </div>


        <?php

            }

        } else {

        ?>


        <div class="card">


            <h3>
                📚 هنوز در کلاسی ثبت‌نام نکرده‌اید
            </h3>


            <p>

                در حال حاضر هیچ ثبت‌نامی برای حساب شما
                در سامانه ثبت نشده است.

            </p>


            <a
                href="classes.php"
                class="btn"
            >

                مشاهده کلاس‌های آموزشی

            </a>


        </div>


        <?php

        }

        ?>


    </div>


    <br>


    <?php if ($user['role'] == 'teacher') { ?>

        <a
            href="teacher_panel.php"
            class="btn"
        >

            بازگشت به پنل مربی

        </a>

    <?php } else { ?>

        <a
            href="user_panel.php"
            class="btn"
        >

            بازگشت به پنل کاربری

        </a>

    <?php } ?>


</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>
```
