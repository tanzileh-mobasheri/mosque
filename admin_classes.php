<?php

session_start();
include "config.php";
require_once __DIR__ . "/jalali.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

/* =====================================================
   ویرایش کلاس
===================================================== */

if (isset($_POST['update_class'])) {

    $class_id = (int)$_POST['class_id'];

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $teacher_id = (int)$_POST['teacher_id'];
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $capacity = (int)$_POST['capacity'];

    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);

    $end_date = !empty($_POST['end_date'])
        ? "'" . mysqli_real_escape_string($conn, $_POST['end_date']) . "'"
        : "NULL";

    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $age_group = mysqli_real_escape_string($conn, $_POST['age_group']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql_teacher = "SELECT full_name
                    FROM users
                    WHERE id='$teacher_id'
                    AND role='teacher'";

    $result_teacher = mysqli_query($conn, $sql_teacher);
    $teacher = mysqli_fetch_assoc($result_teacher);

    if ($teacher) {

        $teacher_name = mysqli_real_escape_string(
            $conn,
            $teacher['full_name']
        );

        $sql_update = "UPDATE classes SET
                       title='$title',
                       teacher_id='$teacher_id',
                       teacher='$teacher_name',
                       time='$time',
                       price='$price',
                       capacity='$capacity',
                       start_date='$start_date',
                       end_date=$end_date,
                       gender='$gender',
                       age_group='$age_group',
                       status='$status'
                       WHERE id='$class_id'";

        if (mysqli_query($conn, $sql_update)) {
            $message = "کلاس با موفقیت ویرایش شد. ✅";
        } else {
            $message = "خطا در ویرایش کلاس: " . mysqli_error($conn);
        }

    } else {
        $message = "مربی انتخاب‌شده معتبر نیست.";
    }
}


/* =====================================================
   افزودن کلاس جدید
===================================================== */

if (isset($_POST['add_class'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $teacher_id = (int)$_POST['teacher_id'];
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $capacity = (int)$_POST['capacity'];

    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);

    $end_date = !empty($_POST['end_date'])
        ? "'" . mysqli_real_escape_string($conn, $_POST['end_date']) . "'"
        : "NULL";

    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $age_group = mysqli_real_escape_string($conn, $_POST['age_group']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql_teacher = "SELECT full_name
                    FROM users
                    WHERE id='$teacher_id'
                    AND role='teacher'";

    $result_teacher = mysqli_query($conn, $sql_teacher);
    $teacher = mysqli_fetch_assoc($result_teacher);

    if ($teacher) {

        $teacher_name = mysqli_real_escape_string(
            $conn,
            $teacher['full_name']
        );

        $sql_insert = "INSERT INTO classes
        (
            title,
            teacher_id,
            teacher,
            time,
            price,
            capacity,
            start_date,
            end_date,
            gender,
            age_group,
            status
        )
        VALUES
        (
            '$title',
            '$teacher_id',
            '$teacher_name',
            '$time',
            '$price',
            '$capacity',
            '$start_date',
            $end_date,
            '$gender',
            '$age_group',
            '$status'
        )";

        if (mysqli_query($conn, $sql_insert)) {
            $message = "کلاس با موفقیت ثبت شد. ✅";
        } else {
            $message = "خطا در ثبت کلاس: " . mysqli_error($conn);
        }

    } else {
        $message = "مربی انتخاب‌شده معتبر نیست.";
    }
}


/* =====================================================
   فعال / غیرفعال کردن کلاس
===================================================== */

if (isset($_GET['toggle_id'])) {

    $class_id = (int)$_GET['toggle_id'];

    $sql_status = "SELECT status
                   FROM classes
                   WHERE id='$class_id'";

    $result_status = mysqli_query($conn, $sql_status);
    $class_status = mysqli_fetch_assoc($result_status);

    if ($class_status) {

        $new_status = ($class_status['status'] == 'فعال')
            ? 'غیرفعال'
            : 'فعال';

        $sql_toggle = "UPDATE classes
                       SET status='$new_status'
                       WHERE id='$class_id'";

        if (mysqli_query($conn, $sql_toggle)) {
            header("Location: admin_classes.php");
            exit();
        } else {
            $message = "خطا در تغییر وضعیت کلاس.";
        }
    }
}


/* =====================================================
   حذف کلاس
===================================================== */

if (isset($_GET['delete_id'])) {

    $class_id = (int)$_GET['delete_id'];

    $sql_delete = "DELETE FROM classes
                   WHERE id='$class_id'";

    if (mysqli_query($conn, $sql_delete)) {
        header("Location: admin_classes.php");
        exit();
    } else {
        $message = "خطا در حذف کلاس: " . mysqli_error($conn);
    }
}


/* =====================================================
   دریافت کلاس برای ویرایش
===================================================== */

$edit_class = null;

if (isset($_GET['edit_id'])) {

    $edit_id = (int)$_GET['edit_id'];

    $sql_edit = "SELECT *
                 FROM classes
                 WHERE id='$edit_id'";

    $result_edit = mysqli_query($conn, $sql_edit);

    if (mysqli_num_rows($result_edit) > 0) {
        $edit_class = mysqli_fetch_assoc($result_edit);
    }
}


/* =====================================================
   دریافت مربیان
===================================================== */

$sql_teachers = "SELECT id, full_name
                 FROM users
                 WHERE role='teacher'
                 ORDER BY full_name";

$result_teachers = mysqli_query($conn, $sql_teachers);


/* =====================================================
   دریافت کلاس‌ها
===================================================== */

$sql_classes = "SELECT *
                FROM classes
                ORDER BY id DESC";

$result_classes = mysqli_query($conn, $sql_classes);

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>مدیریت کلاس‌ها</title>

    <link rel="stylesheet" href="style.css">

    <!-- Jalali DatePicker -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css"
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

        <h1>مدیریت کلاس‌ها</h1>

        <nav>

            <a href="index.php">صفحه اصلی</a>
            |
            <a href="admin_panel.php">پنل مدیریت</a>
            |
            <a href="logout.php">خروج</a>

        </nav>

    </div>

</header>


<main>

<div class="admin-classes">


<?php if ($message != "") { ?>

    <div class="admin-message">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </div>

<?php } ?>


<?php if ($edit_class) { ?>

<!-- =====================================================
     فرم ویرایش
===================================================== -->

<h2>✏️ ویرایش کلاس</h2>

<form method="POST">

    <input
        type="hidden"
        name="class_id"
        value="<?php echo $edit_class['id']; ?>"
    >

    <p>
        <label>عنوان کلاس:</label><br>

        <input
            type="text"
            name="title"
            value="<?php echo htmlspecialchars($edit_class['title'], ENT_QUOTES, 'UTF-8'); ?>"
            required
        >
    </p>


    <p>
        <label>مربی:</label><br>

        <select name="teacher_id" required>

            <option value="" disabled>
                انتخاب مربی
            </option>

            <?php

            mysqli_data_seek($result_teachers, 0);

            while ($teacher_row = mysqli_fetch_assoc($result_teachers)) {

            ?>

                <option
                    value="<?php echo $teacher_row['id']; ?>"
                    <?php
                    if ($teacher_row['id'] == $edit_class['teacher_id']) {
                        echo "selected";
                    }
                    ?>
                >
                    <?php echo htmlspecialchars($teacher_row['full_name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>

            <?php } ?>

        </select>

    </p>


    <p>
        <label>جنسیت:</label><br>

        <select name="gender">

            <option
                value=""
                <?php echo empty($edit_class['gender']) ? 'selected' : ''; ?>
            >
                همه
            </option>

            <option
                value="زن"
                <?php echo ($edit_class['gender'] == 'زن') ? 'selected' : ''; ?>
            >
                زن
            </option>

            <option
                value="مرد"
                <?php echo ($edit_class['gender'] == 'مرد') ? 'selected' : ''; ?>
            >
                مرد
            </option>

        </select>

    </p>


    <p>
        <label>گروه سنی:</label><br>

        <select name="age_group">

            <option value="">
                انتخاب گروه سنی
            </option>

            <option
                value="زیر ۷ سال"
                <?php echo ($edit_class['age_group'] == 'زیر ۷ سال') ? 'selected' : ''; ?>
            >
                زیر ۷ سال
            </option>

            <option
                value="ابتدایی"
                <?php echo ($edit_class['age_group'] == 'ابتدایی') ? 'selected' : ''; ?>
            >
                دوره ابتدایی
            </option>

            <option
                value="متوسطه اول"
                <?php echo ($edit_class['age_group'] == 'متوسطه اول') ? 'selected' : ''; ?>
            >
                دوره متوسطه اول
            </option>

            <option
                value="متوسطه دوم"
                <?php echo ($edit_class['age_group'] == 'متوسطه دوم') ? 'selected' : ''; ?>
            >
                دوره متوسطه دوم
            </option>

            <option
                value="۱۸ سال به بالا"
                <?php echo ($edit_class['age_group'] == '۱۸ سال به بالا') ? 'selected' : ''; ?>
            >
                ۱۸ سال به بالا
            </option>

            <option
                value="۵۰ تا ۷۰ سال"
                <?php echo ($edit_class['age_group'] == '۵۰ تا ۷۰ سال') ? 'selected' : ''; ?>
            >
                ۵۰ تا ۷۰ سال
            </option>

        </select>

    </p>


    <p>
        <label>زمان کلاس:</label><br>

        <input
            type="text"
            name="time"
            value="<?php echo htmlspecialchars($edit_class['time'], ENT_QUOTES, 'UTF-8'); ?>"
            required
        >
    </p>


    <p>
        <label>شهریه:</label><br>

        <input
            type="text"
            name="price"
            value="<?php echo htmlspecialchars($edit_class['price'], ENT_QUOTES, 'UTF-8'); ?>"
            required
        >
    </p>


    <p>
        <label>ظرفیت:</label><br>

        <input
            type="number"
            name="capacity"
            min="1"
            value="<?php echo $edit_class['capacity']; ?>"
            required
        >
    </p>


    <!-- تاریخ شروع ویرایش -->

    <p>

        <label>تاریخ شروع:</label><br>

        <input
            type="text"
            id="edit_start_date_display"
            data-jdp
            data-jdp-only-date
            value="<?php
                echo !empty($edit_class['start_date'])
                    ? jalali_date($edit_class['start_date'])
                    : '';
            ?>"
            autocomplete="off"
            required
        >

        <input
            type="hidden"
            id="edit_start_date"
            name="start_date"
            value="<?php echo $edit_class['start_date']; ?>"
        >

    </p>


    <!-- تاریخ پایان ویرایش -->

    <p>

        <label>تاریخ پایان:</label><br>

        <input
            type="text"
            id="edit_end_date_display"
            data-jdp
            data-jdp-only-date
            value="<?php
                echo !empty($edit_class['end_date'])
                    ? jalali_date($edit_class['end_date'])
                    : '';
            ?>"
            autocomplete="off"
        >

        <input
            type="hidden"
            id="edit_end_date"
            name="end_date"
            value="<?php echo $edit_class['end_date']; ?>"
        >

    </p>


    <p>

        <label>وضعیت:</label><br>

        <select name="status" required>

            <option
                value="فعال"
                <?php echo ($edit_class['status'] == 'فعال') ? 'selected' : ''; ?>
            >
                فعال
            </option>

            <option
                value="غیرفعال"
                <?php echo ($edit_class['status'] == 'غیرفعال') ? 'selected' : ''; ?>
            >
                غیرفعال
            </option>

        </select>

    </p>


    <button
        type="submit"
        name="update_class"
        class="btn"
    >
        ذخیره تغییرات
    </button>

    <a
        href="admin_classes.php"
        class="btn"
    >
        انصراف
    </a>

</form>

<hr>


<?php } else { ?>

<!-- =====================================================
     فرم افزودن کلاس
===================================================== -->

<h2>➕ افزودن کلاس جدید</h2>

<form method="POST">

    <p>
        <label>عنوان کلاس:</label><br>

        <input
            type="text"
            name="title"
            required
        >
    </p>


    <p>
        <label>مربی:</label><br>

        <select name="teacher_id" required>

            <option value="" selected disabled>
                انتخاب مربی
            </option>

            <?php

            while ($teacher_row = mysqli_fetch_assoc($result_teachers)) {

            ?>

                <option value="<?php echo $teacher_row['id']; ?>">

                    <?php echo htmlspecialchars($teacher_row['full_name'], ENT_QUOTES, 'UTF-8'); ?>

                </option>

            <?php } ?>

        </select>

    </p>


    <p>

        <label>جنسیت:</label><br>

        <select name="gender">

            <option value="">همه</option>
            <option value="زن">زن</option>
            <option value="مرد">مرد</option>

        </select>

    </p>


    <p>

        <label>گروه سنی:</label><br>

        <select name="age_group">

            <option value="">
                انتخاب گروه سنی
            </option>

            <option value="زیر ۷ سال">
                زیر ۷ سال
            </option>

            <option value="ابتدایی">
                دوره ابتدایی
            </option>

            <option value="متوسطه اول">
                دوره متوسطه اول
            </option>

            <option value="متوسطه دوم">
                دوره متوسطه دوم
            </option>

            <option value="۱۸ سال به بالا">
                ۱۸ سال به بالا
            </option>

            <option value="۵۰ تا ۷۰ سال">
                ۵۰ تا ۷۰ سال
            </option>

        </select>

    </p>


    <p>

        <label>زمان کلاس:</label><br>

        <input
            type="text"
            name="time"
            placeholder="مثلاً شنبه و دوشنبه ساعت ۱۷"
            required
        >

    </p>


    <p>

        <label>شهریه:</label><br>

        <input
            type="text"
            name="price"
            placeholder="مثلاً ۲۰۰۰۰۰ تومان"
            required
        >

    </p>


    <p>

        <label>ظرفیت:</label><br>

        <input
            type="number"
            name="capacity"
            min="1"
            required
        >

    </p>


    <!-- تاریخ شروع افزودن -->

    <p>

        <label>تاریخ شروع:</label><br>

        <input
            type="text"
            id="add_start_date_display"
            data-jdp
            data-jdp-only-date
            placeholder="انتخاب تاریخ شروع"
            autocomplete="off"
            required
        >

        <input
            type="hidden"
            id="add_start_date"
            name="start_date"
        >

    </p>


    <!-- تاریخ پایان افزودن -->

    <p>

        <label>تاریخ پایان:</label><br>

        <input
            type="text"
            id="add_end_date_display"
            data-jdp
            data-jdp-only-date
            placeholder="انتخاب تاریخ پایان"
            autocomplete="off"
        >

        <input
            type="hidden"
            id="add_end_date"
            name="end_date"
        >

    </p>


    <p>

        <label>وضعیت:</label><br>

        <select name="status" required>

            <option value="فعال">
                فعال
            </option>

            <option value="غیرفعال">
                غیرفعال
            </option>

        </select>

    </p>


    <button
        type="submit"
        name="add_class"
        class="btn"
    >
        ثبت کلاس
    </button>

</form>

<hr>

<?php } ?>


<!-- =====================================================
     فهرست کلاس‌ها
===================================================== -->

<h2>📚 فهرست کلاس‌ها</h2>

<div class="table-box">

<table class="classes-table">

<tr>

    <th>ردیف</th>
    <th>عنوان کلاس</th>
    <th>مربی</th>
    <th>جنسیت</th>
    <th>گروه سنی</th>
    <th>زمان</th>
    <th>شهریه</th>
    <th>ظرفیت</th>
    <th>تاریخ شروع</th>
    <th>تاریخ پایان</th>
    <th>وضعیت</th>
    <th>عملیات</th>

</tr>


<?php

if (mysqli_num_rows($result_classes) > 0) {

    while ($row = mysqli_fetch_assoc($result_classes)) {

?>

<tr>

    <td>
        <?php echo $row['id']; ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['teacher'], ENT_QUOTES, 'UTF-8'); ?>
    </td>

    <td>

        <?php
        echo !empty($row['gender'])
            ? htmlspecialchars($row['gender'], ENT_QUOTES, 'UTF-8')
            : "همه";
        ?>

    </td>

    <td>

        <?php
        echo !empty($row['age_group'])
            ? htmlspecialchars($row['age_group'], ENT_QUOTES, 'UTF-8')
            : "-";
        ?>

    </td>

    <td>
        <?php echo htmlspecialchars($row['time'], ENT_QUOTES, 'UTF-8'); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?>
    </td>

    <td>
        <?php echo $row['capacity']; ?>
    </td>

    <td>

        <?php
        echo !empty($row['start_date'])
            ? jalali_date($row['start_date'])
            : "-";
        ?>

    </td>

    <td>

        <?php

        if (!empty($row['end_date'])) {
            echo jalali_date($row['end_date']);
        } else {
            echo "-";
        }

        ?>

    </td>

    <td>
        <?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?>
    </td>

    <td>

        <a
            href="admin_classes.php?edit_id=<?php echo $row['id']; ?>"
            class="btn"
        >
            ویرایش
        </a>

        <br><br>

        <?php if ($row['status'] == 'فعال') { ?>

            <a
                href="admin_classes.php?toggle_id=<?php echo $row['id']; ?>"
                class="btn"
            >
                غیرفعال کردن
            </a>

        <?php } else { ?>

            <a
                href="admin_classes.php?toggle_id=<?php echo $row['id']; ?>"
                class="btn"
            >
                فعال کردن
            </a>

        <?php } ?>

        <br><br>

        <a
            href="admin_classes.php?delete_id=<?php echo $row['id']; ?>"
            class="btn"
            onclick="return confirm('آیا از حذف این کلاس مطمئن هستید؟');"
        >
            حذف کلاس
        </a>

    </td>

</tr>

<?php

    }

} else {

?>

<tr>

    <td colspan="12">
        هنوز کلاسی ثبت نشده است.
    </td>

</tr>

<?php } ?>

</table>

</div>


<br>


<a
    href="admin_panel.php"
    class="btn"
>
    بازگشت به پنل مدیریت
</a>


</div>

</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


<!-- =====================================================
     JalaliDatePicker
===================================================== -->

<script src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>

<script>

jalaliDatepicker.startWatch({
    targetValueInput: "attr",
    targetValueType: "attr"
});

</script>


</body>
</html>