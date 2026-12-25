```php
<?php

session_start();
include "config.php";

// فقط مدیر اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}


// =========================
// تعداد کاربران
// =========================

$sql_users = "SELECT COUNT(*) AS total
              FROM users
              WHERE role='user'";

$result_users = mysqli_query($conn, $sql_users);
$row_users = mysqli_fetch_assoc($result_users);

$total_users = $row_users['total'];


// =========================
// تعداد مربیان
// =========================

$sql_teachers = "SELECT COUNT(*) AS total
                 FROM users
                 WHERE role='teacher'";

$result_teachers = mysqli_query($conn, $sql_teachers);
$row_teachers = mysqli_fetch_assoc($result_teachers);

$total_teachers = $row_teachers['total'];


// =========================
// تعداد کلاس‌ها
// =========================

$sql_classes = "SELECT COUNT(*) AS total
                FROM classes";

$result_classes_count = mysqli_query($conn, $sql_classes);
$row_classes = mysqli_fetch_assoc($result_classes_count);

$total_classes = $row_classes['total'];


// =========================
// تعداد ثبت‌نام‌ها
// =========================

$sql_registrations = "SELECT COUNT(*) AS total
                      FROM registrations";

$result_registrations = mysqli_query(
    $conn,
    $sql_registrations
);

$row_registrations = mysqli_fetch_assoc(
    $result_registrations
);

$total_registrations = $row_registrations['total'];


// =========================
// گزارش کلاس‌ها
// =========================

$sql_class_report = "SELECT
                        classes.title,
                        classes.teacher,
                        classes.capacity,
                        classes.status,
                        COUNT(registrations.id) AS students_count

                     FROM classes

                     LEFT JOIN registrations
                     ON classes.id = registrations.class_id

                     GROUP BY
                        classes.id,
                        classes.title,
                        classes.teacher,
                        classes.capacity,
                        classes.status

                     ORDER BY classes.id DESC";


$result_class_report = mysqli_query(
    $conn,
    $sql_class_report
);

?>


<!DOCTYPE html>
<html lang="fa">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>گزارش‌ها</title>

    <link rel="stylesheet"
          href="style.css">

</head>


<body>


<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">


    <div class="header-content">

        <h1>گزارش‌های سامانه</h1>


        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="admin_panel.php">
                پنل مدیریت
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
        📊 گزارش کلی سامانه
    </h2>


    <div class="cards">


        <div class="card">

            <h3>
                👤 کاربران
            </h3>

            <p>
                <?php echo $total_users; ?>
                نفر
            </p>

        </div>


        <div class="card">

            <h3>
                👨‍🏫 مربیان
            </h3>

            <p>
                <?php echo $total_teachers; ?>
                نفر
            </p>

        </div>


        <div class="card">

            <h3>
                📚 کلاس‌ها
            </h3>

            <p>
                <?php echo $total_classes; ?>
                کلاس
            </p>

        </div>


        <div class="card">

            <h3>
                📝 ثبت‌نام‌ها
            </h3>

            <p>
                <?php echo $total_registrations; ?>
                ثبت‌نام
            </p>

        </div>


    </div>


    <hr>


    <h2>
        📚 گزارش کلاس‌ها
    </h2>


    <div style="overflow-x:auto;">


        <table
            border="1"
            cellpadding="10"
            cellspacing="0"
            width="100%"
        >

            <tr>

                <th>
                    ردیف
                </th>

                <th>
                    کلاس
                </th>

                <th>
                    مربی
                </th>

                <th>
                    ظرفیت
                </th>

                <th>
                    تعداد ثبت‌نام
                </th>

                <th>
                    وضعیت
                </th>

            </tr>


            <?php

            if (mysqli_num_rows($result_class_report) > 0) {

                $number = 1;

                while (
                    $class =
                    mysqli_fetch_assoc($result_class_report)
                ) {

            ?>


            <tr>

                <td>

                    <?php

                    echo $number;

                    $number++;

                    ?>

                </td>


                <td>

                    <?php
                        echo $class['title'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $class['teacher'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $class['capacity'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $class['students_count'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $class['status'];
                    ?>

                </td>

            </tr>


            <?php

                }

            } else {

            ?>


            <tr>

                <td colspan="6">

                    هنوز گزارشی برای نمایش وجود ندارد.

                </td>

            </tr>


            <?php

            }

            ?>


        </table>


    </div>


    <br>


    <a
        href="admin_panel.php"
        class="btn"
    >

        بازگشت به پنل مدیریت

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
