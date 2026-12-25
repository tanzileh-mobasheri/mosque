```php
<?php

session_start();
include "config.php";

// فقط مدیر اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";


// =========================
// حذف ثبت‌نام
// =========================

if (isset($_GET['delete_id'])) {

    $delete_id = (int) $_GET['delete_id'];

    $sql_delete = "DELETE FROM registrations
                   WHERE id='$delete_id'";

    if (mysqli_query($conn, $sql_delete)) {

        header("Location: admin_registrations.php");
        exit();

    } else {

        $message = "خطا در حذف ثبت‌نام: " . mysqli_error($conn);
    }
}


// =========================
// دریافت ثبت‌نام‌ها
// =========================

$sql_registrations = "SELECT
                        registrations.id,
                        users.full_name,
                        users.national_code,
                        users.phone,
                        classes.title AS class_title,
                        classes.teacher,
                        registrations.created_at

                      FROM registrations

                      INNER JOIN users
                          ON registrations.user_id = users.id

                      INNER JOIN classes
                          ON registrations.class_id = classes.id

                      ORDER BY registrations.id DESC";


$result_registrations = mysqli_query(
    $conn,
    $sql_registrations
);

?>


<!DOCTYPE html>
<html lang="fa">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>مدیریت ثبت‌نام‌ها</title>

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
            مدیریت ثبت‌نام‌ها
        </h1>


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
        📝 فهرست ثبت‌نام‌های کاربران
    </h2>


    <?php if ($message != "") { ?>

        <p>
            <?php echo $message; ?>
        </p>

    <?php } ?>


    <p>
        مدیر می‌تواند ثبت‌نام‌های انجام‌شده را مشاهده و در صورت نیاز حذف کند.
    </p>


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
                    نام کاربر
                </th>

                <th>
                    کد ملی
                </th>

                <th>
                    شماره تماس
                </th>

                <th>
                    کلاس
                </th>

                <th>
                    مربی
                </th>

                <th>
                    تاریخ ثبت‌نام
                </th>

                <th>
                    عملیات
                </th>

            </tr>


            <?php

            if (mysqli_num_rows($result_registrations) > 0) {

                $number = 1;

                while (
                    $registration =
                    mysqli_fetch_assoc($result_registrations)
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
                        echo $registration['full_name'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $registration['national_code'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $registration['phone'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $registration['class_title'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $registration['teacher'];
                    ?>

                </td>


                <td>

                    <?php
                        echo $registration['created_at'];
                    ?>

                </td>


                <td>


                    <a
                        href="admin_registrations.php?delete_id=<?php echo $registration['id']; ?>"
                        class="btn"
                        onclick="return confirm('آیا از حذف این ثبت‌نام مطمئن هستید؟');"
                    >

                        حذف ثبت‌نام

                    </a>


                </td>


            </tr>


            <?php

                }

            } else {

            ?>


            <tr>

                <td colspan="8">

                    هنوز هیچ ثبت‌نامی انجام نشده است.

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
