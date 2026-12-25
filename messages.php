<?php

session_start();
include "config.php";


// ======================================
// فقط کاربران واردشده اجازه ورود دارند
// ======================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$user_id = $_SESSION['user_id'];


// ======================================
// علامت‌گذاری پیام‌های خوانده‌نشده
// ======================================

$sql_read = "UPDATE messages
             SET is_read = 1
             WHERE receiver_id = ?
             AND is_read = 0";

$stmt_read = mysqli_prepare($conn, $sql_read);

mysqli_stmt_bind_param(
    $stmt_read,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt_read);


// ======================================
// دریافت پیام‌های کاربر
// ======================================

$sql = "SELECT
            messages.id,
            messages.subject,
            messages.message,
            messages.is_read,
            messages.created_at,
            users.full_name AS sender_name

        FROM messages

        INNER JOIN users
            ON messages.sender_id = users.id

        WHERE messages.receiver_id = ?

        ORDER BY messages.created_at DESC";


$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>پیام‌های من</title>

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
            ✉️ پیام‌های من
        </h1>


        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="user_panel.php">
                پنل کاربری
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
        📩 پیام‌های دریافتی
    </h2>


    <p>
        در این بخش پیام‌های مربیان و مسئولان سامانه را مشاهده می‌کنید.
    </p>


    <?php

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>


    <div class="card">


        <h3>

            📩

            <?php

            echo htmlspecialchars(
                $row['subject']
            );

            ?>

        </h3>


        <p>

            <strong>
                فرستنده:
            </strong>

            <?php

            echo htmlspecialchars(
                $row['sender_name']
            );

            ?>

        </p>


        <p>

            <strong>
                تاریخ:
            </strong>

            <?php

            echo $row['created_at'];

            ?>

        </p>


        <hr>


        <p>

            <?php

            echo nl2br(
                htmlspecialchars(
                    $row['message']
                )
            );

            ?>

        </p>


        <p style="color: green;">

            ✓ خوانده شده

        </p>


    </div>


    <br>


    <?php

        }

    } else {

    ?>


    <div class="card">

        <h3>
            📭 پیامی ندارید
        </h3>

        <p>
            در حال حاضر پیامی برای شما ارسال نشده است.
        </p>

    </div>


    <?php

    ?>


    <?php

    }

    ?>


    <br>


    <a
        href="user_panel.php"
        class="btn"
    >

        بازگشت به پنل کاربری

    </a>


</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>