<?php

include "config.php";
require_once __DIR__ . "/jalali.php";


// دریافت کلاس‌های فعال
$sql = "SELECT *
        FROM classes
        WHERE status='فعال'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>کلاس‌های فرهنگی</title>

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
            کلاس‌های فرهنگی
        </h1>


        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="announcements.php">
                اطلاعیه‌ها
            </a>

            |

            <a href="about.php">
                درباره ما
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
        کلاس‌های فعال
    </h2>


    <div class="cards">


        <?php if (mysqli_num_rows($result) > 0) { ?>


            <?php while ($row = mysqli_fetch_assoc($result)) { ?>


                <div class="card">


                    <!-- نام کلاس -->

                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $row['title'],
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        ?>

                    </h3>


                    <!-- جنسیت -->

                    <p>

                        <strong>
                            👤 گروه:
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


                    <!-- زمان -->

                    <p>

                        <strong>
                            🕐 زمان:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $row['time'],
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        ?>

                    </p>


                    <!-- گروه سنی -->

                    <p>

                        <strong>
                            👥 گروه سنی:
                        </strong>

                        <?php

                        if (!empty($row['age_group'])) {

                            echo htmlspecialchars(
                                $row['age_group'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        } else {

                            echo "همه";

                        }

                        ?>

                    </p>


                    <!-- ظرفیت -->

                    <p>

                        <strong>
                            ظرفیت:
                        </strong>

                        <?php echo (int)$row['capacity']; ?>

                        نفر

                    </p>


                    <!-- مشاهده جزئیات -->

                    <a
                        href="course-details.php?id=<?php echo (int)$row['id']; ?>"
                        class="btn"
                    >

                        مشاهده جزئیات

                    </a>


                </div>


            <?php } ?>


        <?php } else { ?>


            <div class="card">

                <p>
                    در حال حاضر کلاس فعالی برای نمایش وجود ندارد.
                </p>

            </div>


        <?php } ?>


    </div>


</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>

