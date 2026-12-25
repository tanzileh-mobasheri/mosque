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
// فعال / غیرفعال کردن کاربر
// =========================

if (isset($_GET['toggle_id'])) {

    $user_id = (int) $_GET['toggle_id'];

    $sql_status = "SELECT status
                   FROM users
                   WHERE id='$user_id'";

    $result_status = mysqli_query($conn, $sql_status);

    $user = mysqli_fetch_assoc($result_status);

    if ($user) {

        if ($user_id == $_SESSION['user_id']) {

            $message = "شما نمی‌توانید حساب خودتان را غیرفعال کنید.";

        } else {

            $new_status = ($user['status'] == 1) ? 0 : 1;

            $sql_toggle = "UPDATE users
                           SET status='$new_status'
                           WHERE id='$user_id'";

            if (mysqli_query($conn, $sql_toggle)) {

                header("Location: admin_users.php");
                exit();

            } else {

                $message = "خطا در تغییر وضعیت کاربر.";

            }
        }
    }
}


// =========================
// تغییر نقش کاربر
// =========================

if (isset($_GET['role_id'])) {

    $user_id = (int) $_GET['role_id'];

    $sql_role = "SELECT role
                 FROM users
                 WHERE id='$user_id'";

    $result_role = mysqli_query($conn, $sql_role);

    $user_role = mysqli_fetch_assoc($result_role);

    if ($user_role) {

        if ($user_id == $_SESSION['user_id']) {

            $message = "شما نمی‌توانید نقش حساب مدیر فعلی را تغییر دهید.";

        } elseif ($user_role['role'] == 'user') {

            $sql_change_role = "UPDATE users
                                SET role='teacher'
                                WHERE id='$user_id'";

            if (mysqli_query($conn, $sql_change_role)) {

                header("Location: admin_users.php");
                exit();

            } else {

                $message = "خطا در تغییر نقش کاربر.";

            }

        } elseif ($user_role['role'] == 'teacher') {

            $sql_change_role = "UPDATE users
                                SET role='user'
                                WHERE id='$user_id'";

            if (mysqli_query($conn, $sql_change_role)) {

                header("Location: admin_users.php");
                exit();

            } else {

                $message = "خطا در تغییر نقش کاربر.";

            }
        }
    }
}


// =========================
// دریافت کاربران
// =========================

$sql_users = "SELECT *
              FROM users
              ORDER BY id DESC";

$result_users = mysqli_query($conn, $sql_users);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>مدیریت کاربران</title>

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
            مدیریت کاربران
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
        👥 فهرست کاربران سامانه
    </h2>


    <?php if ($message != "") { ?>

        <p style="color:red;">
            <?php echo $message; ?>
        </p>

    <?php } ?>


    <p>
        مدیر می‌تواند وضعیت و نقش کاربران و همچنین کلاس‌های ثبت‌نام‌شده آن‌ها را مشاهده و مدیریت کند.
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
                    نام
                </th>

                <th>
                    کد ملی
                </th>

                <th>
                    شماره تماس
                </th>

                <th>
                    نقش
                </th>

                <th>
                    کلاس‌های ثبت‌نام‌شده
                </th>

                <th>
                    وضعیت
                </th>

                <th>
                    تغییر نقش
                </th>

                <th>
                    وضعیت حساب
                </th>

            </tr>


            <?php

            if (mysqli_num_rows($result_users) > 0) {

                $number = 1;

                while ($user = mysqli_fetch_assoc($result_users)) {

                    // دریافت کلاس‌های ثبت‌نام‌شده این کاربر
                    $user_id = (int) $user['id'];

                    $sql_registered_classes = "
                        SELECT classes.title
                        FROM registrations
                        INNER JOIN classes
                            ON registrations.class_id = classes.id
                        WHERE registrations.user_id = '$user_id'
                        ORDER BY registrations.created_at DESC
                    ";

                    $result_registered_classes =
                        mysqli_query($conn, $sql_registered_classes);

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
                    echo htmlspecialchars($user['full_name']);
                    ?>

                </td>


                <td>

                    <?php
                    echo htmlspecialchars($user['national_code']);
                    ?>

                </td>


                <td>

                    <?php
                    echo htmlspecialchars($user['phone']);
                    ?>

                </td>


                <td>

                    <?php

                    if ($user['role'] == 'admin') {

                        echo 'مدیر';

                    } elseif ($user['role'] == 'teacher') {

                        echo 'مربی';

                    } else {

                        echo 'کاربر';

                    }

                    ?>

                </td>


                <!-- کلاس‌های ثبت‌نام‌شده -->

                <td>

                    <?php

                    if (
                        $result_registered_classes &&
                        mysqli_num_rows($result_registered_classes) > 0
                    ) {

                        while (
                            $registered_class =
                            mysqli_fetch_assoc($result_registered_classes)
                        ) {

                            echo "🎓 " .
                                 htmlspecialchars(
                                     $registered_class['title']
                                 ) .
                                 "<br>";

                        }

                    } else {

                        echo "ثبت‌نامی ندارد";

                    }

                    ?>

                </td>


                <td>

                    <?php

                    if ($user['status'] == 1) {

                        echo 'فعال ✅';

                    } else {

                        echo 'غیرفعال ❌';

                    }

                    ?>

                </td>


                <!-- تغییر نقش -->

                <td>

                    <?php if ($user['id'] != $_SESSION['user_id']) { ?>


                        <?php if ($user['role'] == 'user') { ?>

                            <a
                                href="admin_users.php?role_id=<?php echo $user['id']; ?>"
                                class="btn"
                                onclick="return confirm('آیا می‌خواهید این کاربر را به مربی تبدیل کنید؟');"
                            >

                                تبدیل به مربی

                            </a>


                        <?php } elseif ($user['role'] == 'teacher') { ?>

                            <a
                                href="admin_users.php?role_id=<?php echo $user['id']; ?>"
                                class="btn"
                                onclick="return confirm('آیا می‌خواهید نقش این مربی به کاربر عادی تغییر کند؟');"
                            >

                                تبدیل به کاربر

                            </a>


                        <?php } else { ?>

                            مدیر فعلی

                        <?php } ?>


                    <?php } else { ?>

                        مدیر فعلی

                    <?php } ?>

                </td>


                <!-- فعال / غیرفعال -->

                <td>

                    <?php if ($user['id'] != $_SESSION['user_id']) { ?>


                        <?php if ($user['status'] == 1) { ?>

                            <a
                                href="admin_users.php?toggle_id=<?php echo $user['id']; ?>"
                                class="btn"
                                onclick="return confirm('آیا از غیرفعال کردن این کاربر مطمئن هستید؟');"
                            >

                                غیرفعال کردن

                            </a>

                        <?php } else { ?>

                            <a
                                href="admin_users.php?toggle_id=<?php echo $user['id']; ?>"
                                class="btn"
                                onclick="return confirm('آیا می‌خواهید این کاربر فعال شود؟');"
                            >

                                فعال کردن

                            </a>

                        <?php } ?>


                    <?php } else { ?>

                        مدیر فعلی

                    <?php } ?>

                </td>


            </tr>


            <?php

                }

            } else {

            ?>


            <tr>

                <td colspan="9">

                    کاربری ثبت نشده است.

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