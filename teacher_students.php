<?php

session_start();
include "config.php";

// فقط مربی اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}


// شناسه مربی وارد شده
$teacher_id = $_SESSION['user_id'];


// =========================
// دریافت اطلاعات مربی
// =========================

$sql_teacher = "SELECT *
                FROM users
                WHERE id='$teacher_id'
                AND role='teacher'";

$result_teacher = mysqli_query($conn, $sql_teacher);

$teacher = mysqli_fetch_assoc($result_teacher);


// =========================
// دریافت هنرجویان کلاس‌های این مربی
// =========================

$sql_students = "SELECT
                    users.id AS student_id,
                    users.full_name,
                    users.national_code,
                    users.phone,
                    classes.title AS class_title,
                    registrations.created_at

                FROM registrations

                INNER JOIN users
                    ON registrations.user_id = users.id

                INNER JOIN classes
                    ON registrations.class_id = classes.id

                WHERE classes.teacher_id = '$teacher_id'

                ORDER BY registrations.created_at DESC";


$result_students = mysqli_query($conn, $sql_students);

?>


<!DOCTYPE html>
<html lang="fa">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>هنرجویان من</title>

    <link rel="stylesheet"
          href="style.css">

</head>


<body>


<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">


    <div class="header-content">

        <h1>هنرجویان من</h1>


        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="teacher_panel.php">
                پنل مربی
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

        👥 هنرجویان کلاس‌های

        <?php echo $teacher['full_name']; ?>

    </h2>


    <p>
        فهرست هنرجویانی که در کلاس‌های شما ثبت‌نام کرده‌اند:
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
                    نام هنرجو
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
                    تاریخ ثبت‌نام
                </th>

                <th>
                    پیام
                </th>

            </tr>


            <?php

            if (mysqli_num_rows($result_students) > 0) {

                $number = 1;

                while (
                    $student =
                    mysqli_fetch_assoc($result_students)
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

                        echo $student['full_name'];

                    ?>

                </td>


                <td>

                    <?php

                        echo $student['national_code'];

                    ?>

                </td>


                <td>

                    <?php

                        echo $student['phone'];

                    ?>

                </td>


                <td>

                    <?php

                        echo $student['class_title'];

                    ?>

                </td>


                <td>

                    <?php

                        echo $student['created_at'];

                    ?>

                </td>


                <td>

                    <a
                        href="send_message.php?student_id=<?php echo $student['student_id']; ?>"
                        class="btn"
                    >

                        ✉️ ارسال پیام

                    </a>

                </td>


            </tr>


            <?php

                }

            } else {

            ?>


            <tr>

                <td colspan="7">

                    در حال حاضر هیچ هنرجویی در کلاس‌های شما ثبت‌نام نکرده است.

                </td>

            </tr>


            <?php

            }

            ?>


        </table>


    </div>


    <br>


    <a
        href="teacher_panel.php"
        class="btn"
    >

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