<?php

session_start();
include "config.php";


// ======================================
// فقط مربی اجازه ورود دارد
// ======================================

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}


// ======================================
// شناسه مربی
// ======================================

$teacher_id = $_SESSION['user_id'];


// ======================================
// بررسی شناسه شاگرد
// ======================================

if (!isset($_GET['student_id']) || empty($_GET['student_id'])) {
    header("Location: teacher_students.php");
    exit();
}

$student_id = intval($_GET['student_id']);


// ======================================
// دریافت اطلاعات مربی
// ======================================

$sql_teacher = "SELECT *
                FROM users
                WHERE id = ?
                AND role = 'teacher'";

$stmt_teacher = mysqli_prepare($conn, $sql_teacher);

mysqli_stmt_bind_param(
    $stmt_teacher,
    "i",
    $teacher_id
);

mysqli_stmt_execute($stmt_teacher);

$result_teacher = mysqli_stmt_get_result($stmt_teacher);

$teacher = mysqli_fetch_assoc($result_teacher);


// اگر مربی پیدا نشد
if (!$teacher) {
    header("Location: login.php");
    exit();
}


// ======================================
// بررسی اینکه شاگرد واقعاً در یکی از
// کلاس‌های همین مربی ثبت‌نام کرده باشد
// ======================================

$sql_student = "SELECT DISTINCT
                    users.id,
                    users.full_name,
                    users.phone

                FROM registrations

                INNER JOIN users
                    ON registrations.user_id = users.id

                INNER JOIN classes
                    ON registrations.class_id = classes.id

                WHERE users.id = ?
                AND classes.teacher_id = ?";

$stmt_student = mysqli_prepare($conn, $sql_student);

mysqli_stmt_bind_param(
    $stmt_student,
    "ii",
    $student_id,
    $teacher_id
);

mysqli_stmt_execute($stmt_student);

$result_student = mysqli_stmt_get_result($stmt_student);

$student = mysqli_fetch_assoc($result_student);


// اگر این شاگرد متعلق به کلاس‌های این مربی نباشد
if (!$student) {
    echo "این هنرجو در کلاس‌های شما ثبت‌نام نکرده است.";
    exit();
}


// ======================================
// ارسال پیام
// ======================================

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);


    // بررسی خالی نبودن فیلدها
    if (empty($subject) || empty($message)) {

        $error = "لطفاً موضوع و متن پیام را وارد کنید.";

    } else {

        // ======================================
        // ذخیره پیام در جدول messages
        // ======================================

        $sql_message = "INSERT INTO messages
                        (sender_id, receiver_id, subject, message, is_read)
                        VALUES (?, ?, ?, ?, 0)";

        $stmt_message = mysqli_prepare(
            $conn,
            $sql_message
        );

        mysqli_stmt_bind_param(
            $stmt_message,
            "iiss",
            $teacher_id,
            $student_id,
            $subject,
            $message
        );


        if (mysqli_stmt_execute($stmt_message)) {

            $success = "پیام با موفقیت ارسال شد.";

            // خالی کردن فرم
            $subject = "";
            $message = "";

        } else {

            $error = "خطا در ارسال پیام.";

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

    <title>ارسال پیام</title>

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
            ارسال پیام به هنرجو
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

            <a href="teacher_students.php">
                هنرجویان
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
        ✉️ ارسال پیام
    </h2>


    <div class="card">

        <p>

            <strong>
                مربی:
            </strong>

            <?php echo htmlspecialchars($teacher['full_name']); ?>

        </p>


        <p>

            <strong>
                گیرنده:
            </strong>

            <?php echo htmlspecialchars($student['full_name']); ?>

        </p>


    </div>


    <br>


    <?php if (!empty($success)) { ?>

        <div class="card">

            <p style="color: green;">

                ✅

                <?php echo $success; ?>

            </p>

        </div>

    <?php } ?>


    <?php if (!empty($error)) { ?>

        <div class="card">

            <p style="color: red;">

                ❌

                <?php echo $error; ?>

            </p>

        </div>

    <?php } ?>


    <div class="card">


        <form method="POST"
              action="">


            <label>

                موضوع پیام:

            </label>


            <br>


            <input
                type="text"
                name="subject"
                value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>"
                placeholder="مثلاً اطلاعیه جلسه فردا"
                required
                style="width:100%; padding:10px;"
            >


            <br>
            <br>


            <label>

                متن پیام:

            </label>


            <br>


            <textarea
                name="message"
                rows="8"
                placeholder="متن پیام خود را وارد کنید..."
                required
                style="width:100%; padding:10px;"
            ><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>


            <br>
            <br>


            <button
                type="submit"
                class="btn"
            >

                📤 ارسال پیام

            </button>


            <a
                href="teacher_students.php"
                class="btn"
            >

                بازگشت

            </a>


        </form>


    </div>


</main>


<footer>

    <p>

        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد

    </p>

</footer>


</body>

</html>