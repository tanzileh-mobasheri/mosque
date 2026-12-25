<?php

include "config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$question_data = null;

if ($id > 0) {
    $sql = "SELECT * FROM weekly_questions
            WHERE id='$id'
            LIMIT 1";
} else {
    $sql = "SELECT * FROM weekly_questions
            WHERE status='فعال'
            ORDER BY id DESC
            LIMIT 1";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $question_data = mysqli_fetch_assoc($result);
}

$archive = mysqli_query(
    $conn,
    "SELECT * FROM weekly_questions
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>در مسیر ظهور با قرآن</title>

    <link rel="stylesheet" href="style.css">
    
</head>

<body>

<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">

    <div class="header-content">

        <h1>در مسیر ظهور با قرآن</h1>

        <nav>
            <a href="index.php">صفحه اصلی</a> |
            <a href="classes.php">کلاس‌ها</a> |
            <a href="announcements.php">اطلاعیه‌ها</a> |
            <a href="about.php">درباره ما</a>
        </nav>

    </div>

</header>

<main>

    <div class="quiz-page">

        <?php if ($question_data): ?>

            <div class="quiz-card">

                <div class="question-title">
                    🌿 پرسش تدبری
                </div>

                <div class="question-text">

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $question_data['question'],
                            ENT_QUOTES,
                            'UTF-8'
                        )
                    );
                    ?>

                </div>

                <div class="short-answer">

                    <h3>💡 پاسخ کوتاه</h3>

                    <p>
                        <?php
                        echo nl2br(
                            htmlspecialchars(
                                $question_data['short_answer'],
                                ENT_QUOTES,
                                'UTF-8'
                            )
                        );
                        ?>
                    </p>

                </div>

                <div class="full-answer">

                    <h3>📖 شرح و پاسخ کامل</h3>

                    <div class="full-answer-text">

                        <?php
                        echo nl2br(
                            htmlspecialchars(
                                $question_data['full_answer'],
                                ENT_QUOTES,
                                'UTF-8'
                            )
                        );
                        ?>

                    </div>

                </div>

                <div class="quiz-buttons">

                    <a href="index.php" class="btn">
                        🏠 بازگشت به صفحه اصلی
                    </a>

                </div>

            </div>

        <?php else: ?>

            <div class="no-question">

                📖 هنوز مطلبی در این بخش ثبت نشده است.

                <br>

                به‌زودی مطالب جدید قرآنی و مهدوی
                در این بخش قرار خواهد گرفت.

            </div>

        <?php endif; ?>


        <h2 class="archive-title">
            📚 آرشیو مطالب
        </h2>


        <?php if ($archive && mysqli_num_rows($archive) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($archive)): ?>

                <div class="archive-card">

                    <div class="archive-question">

                        🌿

                        <?php
                        echo htmlspecialchars(
                            $row['question'],
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>

                    </div>

                    <a
                        href="quiz.php?id=<?php echo (int)$row['id']; ?>"
                        class="archive-button"
                    >
                        👁 مشاهده مطلب
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-question">
                هنوز مطلبی در آرشیو ثبت نشده است.
            </div>

        <?php endif; ?>

    </div>

</main>

<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>

</body>

</html>