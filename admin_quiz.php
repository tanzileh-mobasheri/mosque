<?php

session_start();
include "config.php";

// فقط مدیر اجازه ورود دارد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql_admin = "
    SELECT *
    FROM users
    WHERE id='$user_id'
    AND role='admin'
";

$result_admin = mysqli_query($conn, $sql_admin);
$admin = mysqli_fetch_assoc($result_admin);

$message = "";

// پیام‌ها
if (isset($_GET['success'])) {

    if ($_GET['success'] == 'add') {
        $message = "مطلب با موفقیت ثبت شد.";
    } elseif ($_GET['success'] == 'edit') {
        $message = "مطلب با موفقیت ویرایش شد.";
    } elseif ($_GET['success'] == 'delete') {
        $message = "مطلب با موفقیت حذف شد.";
    }
}

// حذف مطلب
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    if ($id > 0) {

        $sql_delete = "
            DELETE FROM weekly_questions
            WHERE id='$id'
        ";

        if (mysqli_query($conn, $sql_delete)) {
            header("Location: admin_quiz.php?success=delete");
            exit();
        } else {
            $message = "خطا در حذف مطلب: " . mysqli_error($conn);
        }
    }
}

// افزودن مطلب
if (isset($_POST['add_question'])) {

    $question = trim($_POST['question'] ?? '');
    $short_answer = trim($_POST['short_answer'] ?? '');
    $full_answer = trim($_POST['full_answer'] ?? '');
    $status = trim($_POST['status'] ?? 'فعال');

    if ($question == '') {
        $message = "لطفاً پرسش را وارد کنید.";
    } elseif ($short_answer == '') {
        $message = "لطفاً پاسخ کوتاه را وارد کنید.";
    } elseif ($full_answer == '') {
        $message = "لطفاً پاسخ کامل را وارد کنید.";
    }

    if ($status != 'فعال' && $status != 'غیرفعال') {
        $status = 'فعال';
    }

    if ($message == "") {

        $question = mysqli_real_escape_string($conn, $question);
        $short_answer = mysqli_real_escape_string($conn, $short_answer);
        $full_answer = mysqli_real_escape_string($conn, $full_answer);
        $status = mysqli_real_escape_string($conn, $status);

        $sql_insert = "
            INSERT INTO weekly_questions
            (question, short_answer, full_answer, status)
            VALUES
            ('$question', '$short_answer', '$full_answer', '$status')
        ";

        if (mysqli_query($conn, $sql_insert)) {
            header("Location: admin_quiz.php?success=add");
            exit();
        } else {
            $message = "خطا در ثبت مطلب: " . mysqli_error($conn);
        }
    }
}

// ویرایش مطلب
if (isset($_POST['edit_question'])) {

    $id = (int)($_POST['id'] ?? 0);

    $question = trim($_POST['question'] ?? '');
    $short_answer = trim($_POST['short_answer'] ?? '');
    $full_answer = trim($_POST['full_answer'] ?? '');
    $status = trim($_POST['status'] ?? 'فعال');

    if ($id <= 0) {
        $message = "شناسه مطلب نامعتبر است.";
    } elseif ($question == '') {
        $message = "لطفاً پرسش را وارد کنید.";
    } elseif ($short_answer == '') {
        $message = "لطفاً پاسخ کوتاه را وارد کنید.";
    } elseif ($full_answer == '') {
        $message = "لطفاً پاسخ کامل را وارد کنید.";
    }

    if ($status != 'فعال' && $status != 'غیرفعال') {
        $status = 'فعال';
    }

    if ($message == "") {

        $question = mysqli_real_escape_string($conn, $question);
        $short_answer = mysqli_real_escape_string($conn, $short_answer);
        $full_answer = mysqli_real_escape_string($conn, $full_answer);
        $status = mysqli_real_escape_string($conn, $status);

        $sql_update = "
            UPDATE weekly_questions SET
                question='$question',
                short_answer='$short_answer',
                full_answer='$full_answer',
                status='$status'
            WHERE id='$id'
        ";

        if (mysqli_query($conn, $sql_update)) {
            header("Location: admin_quiz.php?success=edit");
            exit();
        } else {
            $message = "خطا در ویرایش مطلب: " . mysqli_error($conn);
        }
    }
}

// مطلب برای ویرایش
$edit_data = null;

if (isset($_GET['edit'])) {

    $edit_id = (int)$_GET['edit'];

    $sql_edit = "
        SELECT *
        FROM weekly_questions
        WHERE id='$edit_id'
        LIMIT 1
    ";

    $result_edit = mysqli_query($conn, $sql_edit);

    if ($result_edit && mysqli_num_rows($result_edit) > 0) {
        $edit_data = mysqli_fetch_assoc($result_edit);
    }
}

// دریافت مطالب
$sql_questions = "
    SELECT *
    FROM weekly_questions
    ORDER BY id DESC
";

$result_questions = mysqli_query($conn, $sql_questions);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>🌿 در مسیر ظهور با قرآن</title>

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
            🌿 در مسیر ظهور با قرآن
        </h1>

        <nav>

            <a href="index.php">
                صفحه اصلی
            </a>

            |

            <a href="classes.php">
                کلاس‌ها
            </a>

            |

            <a href="about.php">
                درباره ما
            </a>

        </nav>

    </div>

</header>


<main>

<div class="quiz-admin">


    <h2 class="quiz-admin-title">
        🌿 مدیریت در مسیر ظهور با قرآن
    </h2>

    <p class="quiz-admin-description">
        در این بخش می‌توانید پرسش‌های تدبری را به همراه پاسخ کوتاه و شرح کامل ثبت و مدیریت کنید.
    </p>


    <?php if ($message != ""): ?>

        <div class="quiz-admin-message">

            <?php
            echo htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            );
            ?>

        </div>

    <?php endif; ?>


    <?php if ($edit_data): ?>

        <h3 class="quiz-section-title">
            ✏️ ویرایش مطلب
        </h3>


        <form method="post"
              action="admin_quiz.php"
              class="quiz-admin-form">

            <input type="hidden"
                   name="id"
                   value="<?php echo (int)$edit_data['id']; ?>">


            <p>

                <label>
                    🌿 پرسش تدبری:
                </label>

                <br>

                <textarea name="question"
                          rows="4"
                          class="quiz-input"
                          required><?php
                    echo htmlspecialchars(
                        $edit_data['question'],
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?></textarea>

            </p>


            <p>

                <label>
                    💡 پاسخ کوتاه:
                </label>

                <br>

                <textarea name="short_answer"
                          rows="4"
                          class="quiz-input"
                          required><?php
                    echo htmlspecialchars(
                        $edit_data['short_answer'],
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?></textarea>

            </p>


            <p>

                <label>
                    📖 شرح و پاسخ کامل:
                </label>

                <br>

                <textarea name="full_answer"
                          rows="8"
                          class="quiz-input"
                          required><?php
                    echo htmlspecialchars(
                        $edit_data['full_answer'],
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?></textarea>

            </p>


            <p>

                <label>
                    وضعیت:
                </label>

                <select name="status">

                    <option value="فعال"
                        <?php
                        if ($edit_data['status'] == 'فعال') {
                            echo 'selected';
                        }
                        ?>>
                        فعال
                    </option>

                    <option value="غیرفعال"
                        <?php
                        if ($edit_data['status'] == 'غیرفعال') {
                            echo 'selected';
                        }
                        ?>>
                        غیرفعال
                    </option>

                </select>

            </p>


            <button type="submit"
                    name="edit_question"
                    class="btn">

                💾 ذخیره تغییرات

            </button>

            <a href="admin_quiz.php"
               class="btn">

                ❌ انصراف

            </a>

        </form>


    <?php else: ?>


        <h3 class="quiz-section-title">
            ➕ افزودن مطلب جدید
        </h3>


        <form method="post"
              action="admin_quiz.php"
              class="quiz-admin-form">

            <p>

                <label>
                    🌿 پرسش تدبری:
                </label>

                <br>

                <textarea name="question"
                          rows="4"
                          class="quiz-input"
                          placeholder="پرسش تدبری را وارد کنید."
                          required></textarea>

            </p>


            <p>

                <label>
                    💡 پاسخ کوتاه:
                </label>

                <br>

                <textarea name="short_answer"
                          rows="4"
                          class="quiz-input"
                          placeholder="پاسخ کوتاه را وارد کنید."
                          required></textarea>

            </p>


            <p>

                <label>
                    📖 شرح و پاسخ کامل:
                </label>

                <br>

                <textarea name="full_answer"
                          rows="8"
                          class="quiz-input"
                          placeholder="شرح و پاسخ کامل را وارد کنید."
                          required></textarea>

            </p>


            <p>

                <label>
                    وضعیت:
                </label>

                <select name="status">

                    <option value="فعال">
                        فعال
                    </option>

                    <option value="غیرفعال">
                        غیرفعال
                    </option>

                </select>

            </p>


            <button type="submit"
                    name="add_question"
                    class="btn">

                ➕ ثبت مطلب

            </button>

        </form>

    <?php endif; ?>


    <hr>


    <h3 class="quiz-section-title">
        📚 آرشیو مطالب
    </h3>


    <div class="quiz-table-box">

        <table class="quiz-table">

            <tr>

                <th>ردیف</th>

                <th>پرسش</th>

                <th>وضعیت</th>

                <th>عملیات</th>

            </tr>


            <?php

            $counter = 1;

            if (
                $result_questions &&
                mysqli_num_rows($result_questions) > 0
            ):

                while (
                    $row =
                    mysqli_fetch_assoc(
                        $result_questions
                    )
                ):

            ?>

                <tr>

                    <td>
                        <?php echo $counter++; ?>
                    </td>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row['question'],
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </td>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row['status'],
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </td>

                    <td class="quiz-actions">

                        <a href="quiz.php?id=<?php echo (int)$row['id']; ?>"
                           class="btn"
                           target="_blank">
                            👁 مشاهده
                        </a>

                        <a href="admin_quiz.php?edit=<?php echo (int)$row['id']; ?>"
                           class="btn">
                            ✏️ ویرایش
                        </a>

                        <a href="admin_quiz.php?delete=<?php echo (int)$row['id']; ?>"
                           class="btn"
                           onclick="return confirm('آیا از حذف این مطلب مطمئن هستید؟');">
                            🗑 حذف
                        </a>

                    </td>

                </tr>

            <?php

                endwhile;

            else:

            ?>

                <tr>

                    <td colspan="4">
                        هنوز مطلبی ثبت نشده است.
                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>


    <br>


    <a href="admin_panel.php"
       class="btn">

        بازگشت به پنل مدیریت

    </a>


</div>

</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>