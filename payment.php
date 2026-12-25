<?php

session_start();
include "config.php";

// بررسی ورود کاربر
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// دریافت شناسه کلاس از GET یا POST
$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : (isset($_POST['id']) ? (int) $_POST['id'] : 0);

// اگر شناسه کلاس وجود نداشت
if ($id <= 0) {
    header("Location: classes.php");
    exit();
}

// دریافت اطلاعات کلاس
$sql = "SELECT * FROM classes WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: classes.php");
    exit();
}

$row = mysqli_fetch_assoc($result);


// وقتی کاربر روی دکمه پرداخت آنلاین کلیک می‌کند
if (isset($_POST['register'])) {

    $user_id = $_SESSION['user_id'];
    $class_id = $row['id'];


    // =========================
    // بررسی فعال بودن کلاس
    // =========================

    if ($row['status'] != 'فعال') {

        echo "<script>
                alert('این کلاس در حال حاضر غیرفعال است.');
                window.location.href='classes.php';
              </script>";

        exit();
    }


    // =========================
    // بررسی جنسیت کاربر و کلاس
    // =========================

    $user_gender_sql = "SELECT gender
                        FROM users
                        WHERE id='$user_id'";

    $user_gender_result = mysqli_query($conn, $user_gender_sql);

    $user_gender_row = mysqli_fetch_assoc($user_gender_result);

    $user_gender = $user_gender_row['gender'];

    $class_gender = $row['gender'];


    // اگر کلاس مخصوص بانوان باشد
    if ($class_gender == 'زن' && $user_gender != 'زن') {

        echo "<script>
                alert('این کلاس فقط مخصوص بانوان است و امکان ثبت‌نام برای آقایان وجود ندارد.');
                window.location.href='classes.php';
              </script>";

        exit();
    }


    // اگر کلاس مخصوص آقایان باشد
    if ($class_gender == 'مرد' && $user_gender != 'مرد') {

        echo "<script>
                alert('این کلاس فقط مخصوص آقایان است و امکان ثبت‌نام برای بانوان وجود ندارد.');
                window.location.href='classes.php';
              </script>";

        exit();
    }


    // =========================
    // بررسی ثبت‌نام قبلی
    // =========================

    $check_sql = "SELECT *
                  FROM registrations
                  WHERE user_id='$user_id'
                  AND class_id='$class_id'";

    $check_result = mysqli_query($conn, $check_sql);


    if (mysqli_num_rows($check_result) > 0) {

        echo "<script>
                alert('شما قبلاً در این کلاس ثبت‌نام کرده‌اید.');
              </script>";

    } else {


        // =========================
        // بررسی ظرفیت کلاس
        // =========================

        $count_sql = "SELECT COUNT(*) AS total
                      FROM registrations
                      WHERE class_id='$class_id'";

        $count_result = mysqli_query($conn, $count_sql);

        $count_row = mysqli_fetch_assoc($count_result);

        $registered_count = $count_row['total'];


        // اگر ظرفیت تکمیل شده باشد
        if ($registered_count >= $row['capacity']) {

            echo "<script>
                    alert('ظرفیت این کلاس تکمیل شده است.');
                  </script>";

        } else {


            // =========================
            // ثبت‌نام
            // =========================

            $insert_sql = "INSERT INTO registrations
                           (user_id, class_id)
                           VALUES
                           ('$user_id', '$class_id')";


            if (mysqli_query($conn, $insert_sql)) {

                echo "<script>
                        alert('پرداخت با موفقیت انجام شد و ثبت‌نام شما در کلاس ثبت شد.');
                        window.location.href='index.php';
                      </script>";

                exit();

            } else {

                echo "<script>
                        alert('خطا در ثبت‌نام. دوباره تلاش کنید.');
                      </script>";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fa">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>پرداخت شهریه</title>

    <link rel="stylesheet"
          href="style.css">

</head>

<body>


<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">


    <div class="header-content">

        <h1>پرداخت شهریه</h1>


        <nav>

            <a href="index.php">صفحه اصلی</a> |

            <a href="classes.php">کلاس‌ها</a> |

            <a href="announcements.php">اطلاعیه‌ها</a> |

            <a href="about.php">درباره ما</a> |

            <a href="contact.php">تماس با ما</a> |

            <a href="user_panel.php">پنل کاربری</a> |

            <a href="logout.php">خروج</a>

        </nav>

    </div>

</header>


<main>


    <h2>پرداخت شهریه دوره</h2>


    <p>

        <strong>نام دوره:</strong>

        <?php echo $row['title']; ?>

    </p>


    <p>

        <strong>مبلغ:</strong>

        <?php echo $row['price']; ?>

    </p>


    <p>

        <strong>مربی:</strong>

        <?php echo $row['teacher']; ?>

    </p>


    <p>

        <strong>ظرفیت:</strong>

        <?php echo $row['capacity']; ?>

    </p>


    <p>

        <strong>وضعیت:</strong>

        <?php echo $row['status']; ?>

    </p>


    <?php if ($row['status'] == 'فعال') { ?>

        <p>
            پس از انتخاب گزینه زیر، پرداخت و ثبت‌نام شما در این دوره انجام خواهد شد.
        </p>


        <form method="post">


            <input
                type="hidden"
                name="id"
                value="<?php echo $row['id']; ?>"
            >


            <button
                type="submit"
                name="register"
                class="btn"
            >

                پرداخت آنلاین

            </button>


        </form>


    <?php } else { ?>

        <p>
            این کلاس در حال حاضر غیرفعال است و امکان ثبت‌نام وجود ندارد.
        </p>

    <?php } ?>


    <br>


    <a href="classes.php" class="btn">
        بازگشت به کلاس‌ها
    </a>


    <p>

        توجه: این بخش به‌صورت شبیه‌سازی پرداخت آنلاین
        برای پروژه طراحی شده است.

    </p>


</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>