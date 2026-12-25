<?php

include "config.php";
require_once __DIR__ . "/jalali.php";

// دریافت شناسه کلاس
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// اگر شناسه معتبر نبود
if ($id <= 0) {
    header("Location: classes.php");
    exit();
}

// دریافت اطلاعات کلاس
$sql = "SELECT *
        FROM classes
        WHERE id='$id'
        LIMIT 1";

$result = mysqli_query($conn, $sql);

// اگر کلاس پیدا نشد
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: classes.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>جزئیات کلاس</title>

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
            جزئیات کلاس
        </h1>

        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="classes.php">
                کلاس‌ها
            </a>

        </nav>

    </div>

</header>


<main>

    <div class="cards">

        <div class="card">

            <h2>
                <?php echo htmlspecialchars($row['title']); ?>
            </h2>


            <p>

                <strong>
                    مربی:
                </strong>

                <?php echo htmlspecialchars($row['teacher']); ?>

            </p>


            <p>

                <strong>
                    گروه سنی:
                </strong>

                <?php

                if (!empty($row['age_group'])) {

                    echo htmlspecialchars($row['age_group']);

                } else {

                    echo "همه";

                }

                ?>

            </p>


            <p>

                <strong>
                    گروه:
                </strong>

                <?php

                if ($row['gender'] == 'زن') {

                    echo "مخصوص بانوان";

                } elseif ($row['gender'] == 'مرد') {

                    echo "مخصوص آقایان";

                } else {

                    echo "همه";

                }

                ?>

            </p>


            <p>

                <strong>
                    زمان برگزاری:
                </strong>

                <?php echo htmlspecialchars($row['time']); ?>

            </p>


            <p>

                <strong>
                    ظرفیت:
                </strong>

                <?php echo (int)$row['capacity']; ?>

                نفر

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

                <?php

                if (!empty($row['start_date'])) {

                    echo jalali_date($row['start_date']);

                } else {

                    echo "-";

                }

                ?>

            </p>


            <p>

                <strong>
                    تاریخ پایان:
                </strong>

                <?php

                if (!empty($row['end_date'])) {

                    echo jalali_date($row['end_date']);

                } else {

                    echo "-";

                }

                ?>

            </p>


            <p>

                <strong>
                    وضعیت:
                </strong>

                <?php

                if ($row['status'] == 'فعال') {

                    echo "فعال";

                } else {

                    echo "غیرفعال";

                }

                ?>

            </p>


            <?php if ($row['status'] == 'فعال') { ?>

                <a
                    href="payment.php?id=<?php echo (int)$row['id']; ?>"
                    class="btn"
                >

                    ثبت‌نام و پرداخت شهریه

                </a>

            <?php } else { ?>

                <p>

                    این کلاس در حال حاضر غیرفعال است
                    و امکان ثبت‌نام وجود ندارد.

                </p>

            <?php } ?>


            <br>
            <br>


            <a
                href="classes.php"
                class="btn"
            >

                بازگشت به کلاس‌ها

            </a>

        </div>

    </div>

</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌های فرهنگی مسجد
    </p>

</footer>

</body>

</html>
