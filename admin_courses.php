<?php

session_start();
include "config.php";


// فقط مدیر اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}


$message = "";


// =====================================================
// ویرایش دوره
// =====================================================

if (isset($_POST['update_course'])) {

    $course_id = (int) $_POST['course_id'];

    $category_id = !empty($_POST['category_id'])
        ? (int) $_POST['category_id']
        : 0;

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $status = isset($_POST['status'])
        ? 1
        : 0;


    $category_value = ($category_id > 0)
        ? $category_id
        : "NULL";


    $sql_update = "UPDATE courses SET

                   category_id=$category_value,

                   title='$title',

                   description='$description',

                   status='$status'

                   WHERE id='$course_id'";


    if (mysqli_query($conn, $sql_update)) {

        $message = "دوره با موفقیت ویرایش شد. ✅";

    } else {

        $message =
            "خطا در ویرایش دوره: "
            . mysqli_error($conn);

    }
}


// =====================================================
// افزودن دوره جدید
// =====================================================

if (isset($_POST['add_course'])) {

    $category_id = !empty($_POST['category_id'])
        ? (int) $_POST['category_id']
        : 0;

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $status = 1;


    $category_value = ($category_id > 0)
        ? $category_id
        : "NULL";


    $sql_insert = "INSERT INTO courses
    (
        category_id,
        title,
        description,
        status
    )

    VALUES
    (
        $category_value,
        '$title',
        '$description',
        '$status'
    )";


    if (mysqli_query($conn, $sql_insert)) {

        $message = "دوره با موفقیت ثبت شد. ✅";

    } else {

        $message =
            "خطا در ثبت دوره: "
            . mysqli_error($conn);

    }
}


// =====================================================
// فعال / غیرفعال کردن دوره
// =====================================================

if (isset($_GET['toggle_id'])) {

    $course_id = (int) $_GET['toggle_id'];


    $sql_status = "SELECT status
                   FROM courses
                   WHERE id='$course_id'";


    $result_status = mysqli_query(
        $conn,
        $sql_status
    );


    $course_status = mysqli_fetch_assoc(
        $result_status
    );


    if ($course_status) {

        $new_status =
            ($course_status['status'] == 1)
            ? 0
            : 1;


        $sql_toggle = "UPDATE courses
                       SET status='$new_status'
                       WHERE id='$course_id'";


        if (mysqli_query($conn, $sql_toggle)) {

            header(
                "Location: admin_courses.php"
            );

            exit();

        } else {

            $message =
                "خطا در تغییر وضعیت دوره.";

        }
    }
}


// =====================================================
// حذف دوره
// =====================================================

if (isset($_GET['delete_id'])) {

    $course_id = (int) $_GET['delete_id'];


    $sql_delete = "DELETE FROM courses
                   WHERE id='$course_id'";


    if (mysqli_query($conn, $sql_delete)) {

        header(
            "Location: admin_courses.php"
        );

        exit();

    } else {

        $message =
            "خطا در حذف دوره: "
            . mysqli_error($conn);

    }
}


// =====================================================
// دریافت دوره برای ویرایش
// =====================================================

$edit_course = null;


if (isset($_GET['edit_id'])) {

    $edit_id = (int) $_GET['edit_id'];


    $sql_edit = "SELECT *
                 FROM courses
                 WHERE id='$edit_id'";


    $result_edit = mysqli_query(
        $conn,
        $sql_edit
    );


    if (
        mysqli_num_rows(
            $result_edit
        ) > 0
    ) {

        $edit_course =
            mysqli_fetch_assoc(
                $result_edit
            );

    }
}


// =====================================================
// دریافت دسته‌بندی‌ها
// =====================================================

$sql_categories = "SELECT id, name
                   FROM categories
                   ORDER BY name";


$result_categories = mysqli_query(
    $conn,
    $sql_categories
);


// =====================================================
// دریافت دوره‌ها
// =====================================================

$sql_courses = "SELECT
                    courses.*,
                    categories.name AS category_name

                FROM courses

                LEFT JOIN categories
                    ON courses.category_id = categories.id

                ORDER BY courses.id DESC";


$result_courses = mysqli_query(
    $conn,
    $sql_courses
);

?>


<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>مدیریت دوره‌ها</title>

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
            مدیریت دوره‌ها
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


<?php if ($message != "") { ?>

    <p>
        <?php echo $message; ?>
    </p>

<?php } ?>


<?php if ($edit_course) { ?>


    <!-- ================================================= -->
    <!-- فرم ویرایش دوره -->
    <!-- ================================================= -->

    <h2>
        ✏️ ویرایش دوره
    </h2>


    <form method="POST">


        <input
            type="hidden"
            name="course_id"
            value="<?php echo $edit_course['id']; ?>"
        >


        <p>

            <label>
                دسته‌بندی:
            </label>

            <br>


            <select
                name="category_id"
            >

                <option value="">
                    بدون دسته‌بندی
                </option>


                <?php

                mysqli_data_seek(
                    $result_categories,
                    0
                );


                while (
                    $category_row =
                    mysqli_fetch_assoc(
                        $result_categories
                    )
                ) {

                ?>


                    <option
                        value="<?php echo $category_row['id']; ?>"

                        <?php

                        if (
                            $category_row['id']
                            == $edit_course['category_id']
                        ) {

                            echo "selected";

                        }

                        ?>
                    >

                        <?php
                        echo $category_row['name'];
                        ?>

                    </option>


                <?php } ?>


            </select>

        </p>


        <p>

            <label>
                عنوان دوره:
            </label>

            <br>


            <input
                type="text"
                name="title"
                value="<?php echo $edit_course['title']; ?>"
                required
            >

        </p>


        <p>

            <label>
                توضیحات:
            </label>

            <br>


            <textarea
                name="description"
                rows="5"
            ><?php echo $edit_course['description']; ?></textarea>

        </p>


        <p>

            <label>
                وضعیت:
            </label>

            <br>


            <label>

                <input
                    type="checkbox"
                    name="status"
                    <?php

                    if (
                        $edit_course['status'] == 1
                    ) {

                        echo "checked";

                    }

                    ?>
                >

                دوره فعال است

            </label>

        </p>


        <button
            type="submit"
            name="update_course"
            class="btn"
        >

            ذخیره تغییرات

        </button>


        <br><br>


        <a
            href="admin_courses.php"
            class="btn"
        >

            انصراف

        </a>


    </form>


    <hr>


<?php } else { ?>


    <!-- ================================================= -->
    <!-- فرم افزودن دوره -->
    <!-- ================================================= -->

    <h2>
        ➕ افزودن دوره جدید
    </h2>


    <form method="POST">


        <p>

            <label>
                دسته‌بندی:
            </label>

            <br>


            <select
                name="category_id"
            >

                <option value=""
                        selected>

                    بدون دسته‌بندی

                </option>


                <?php

                mysqli_data_seek(
                    $result_categories,
                    0
                );


                while (
                    $category_row =
                    mysqli_fetch_assoc(
                        $result_categories
                    )
                ) {

                ?>


                    <option
                        value="<?php echo $category_row['id']; ?>"
                    >

                        <?php
                        echo $category_row['name'];
                        ?>

                    </option>


                <?php } ?>


            </select>

        </p>


        <p>

            <label>
                عنوان دوره:
            </label>

            <br>


            <input
                type="text"
                name="title"
                placeholder="مثلاً آموزش احکام"
                required
            >

        </p>


        <p>

            <label>
                توضیحات:
            </label>

            <br>


            <textarea
                name="description"
                rows="5"
                placeholder="توضیح کوتاهی درباره دوره"
            ></textarea>

        </p>


        <button
            type="submit"
            name="add_course"
            class="btn"
        >

            ثبت دوره

        </button>


    </form>


    <hr>


<?php } ?>


<!-- ================================================= -->
<!-- فهرست دوره‌ها -->
<!-- ================================================= -->

<h2>
    🎓 فهرست دوره‌ها
</h2>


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
                عنوان دوره
            </th>

            <th>
                دسته‌بندی
            </th>

            <th>
                توضیحات
            </th>

            <th>
                وضعیت
            </th>

            <th>
                عملیات
            </th>

        </tr>


        <?php

        if (
            mysqli_num_rows(
                $result_courses
            ) > 0
        ) {


            while (
                $row =
                mysqli_fetch_assoc(
                    $result_courses
                )
            ) {

        ?>


        <tr>


            <td>

                <?php
                echo $row['id'];
                ?>

            </td>


            <td>

                <?php
                echo $row['title'];
                ?>

            </td>


            <td>

                <?php

                if (
                    !empty(
                        $row['category_name']
                    )
                ) {

                    echo $row['category_name'];

                } else {

                    echo "-";

                }

                ?>

            </td>


            <td>

                <?php

                if (
                    !empty(
                        $row['description']
                    )
                ) {

                    echo nl2br(
                        $row['description']
                    );

                } else {

                    echo "-";

                }

                ?>

            </td>


            <td>

                <?php

                if (
                    $row['status'] == 1
                ) {

                    echo "فعال ✅";

                } else {

                    echo "غیرفعال ❌";

                }

                ?>

            </td>


            <td>


                <a
                    href="admin_courses.php?edit_id=<?php echo $row['id']; ?>"
                    class="btn"
                >

                    ویرایش

                </a>


                <br><br>


                <?php

                if (
                    $row['status'] == 1
                ) {

                ?>

                    <a
                        href="admin_courses.php?toggle_id=<?php echo $row['id']; ?>"
                        class="btn"
                    >

                        غیرفعال کردن

                    </a>

                <?php

                } else {

                ?>

                    <a
                        href="admin_courses.php?toggle_id=<?php echo $row['id']; ?>"
                        class="btn"
                    >

                        فعال کردن

                    </a>

                <?php } ?>


                <br><br>


                <a
                    href="admin_courses.php?delete_id=<?php echo $row['id']; ?>"
                    class="btn"
                    onclick="return confirm('آیا از حذف این دوره مطمئن هستید؟');"
                >

                    حذف دوره

                </a>


            </td>


        </tr>


        <?php

            }

        } else {

        ?>


        <tr>

            <td colspan="6">

                هنوز دوره‌ای ثبت نشده است.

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


</main>


<footer>

    <p>
        © ۱۴۰۵ - سامانه مدیریت کلاس‌ها و دوره‌های فرهنگی مسجد
    </p>

</footer>


</body>

</html>