<?php

session_start();
include "config.php";
require_once __DIR__ . "/jalali.php";

// فقط مدیر اجازه ورود داشته باشد
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";


// ==================================================
// افزودن اطلاعیه
// ==================================================

if (isset($_POST['add_announcement'])) {

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $content = mysqli_real_escape_string(
        $conn,
        $_POST['content']
    );

    $sql_insert = "INSERT INTO announcements
                   (title, content)
                   VALUES
                   ('$title', '$content')";

    if (mysqli_query($conn, $sql_insert)) {

        header("Location: admin_announcements.php?success=add");
        exit();

    } else {

        $message = "خطا در ثبت اطلاعیه: "
                 . mysqli_error($conn);
    }
}


// ==================================================
// ویرایش اطلاعیه
// ==================================================

if (isset($_POST['edit_announcement'])) {

    $id = (int) $_POST['id'];

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $content = mysqli_real_escape_string(
        $conn,
        $_POST['content']
    );

    $sql_update = "UPDATE announcements SET
                   title='$title',
                   content='$content'
                   WHERE id='$id'";

    if (mysqli_query($conn, $sql_update)) {

        header("Location: admin_announcements.php?success=edit");
        exit();

    } else {

        $message = "خطا در ویرایش اطلاعیه: "
                 . mysqli_error($conn);
    }
}


// ==================================================
// پیام موفقیت
// ==================================================

if (isset($_GET['success'])) {

    if ($_GET['success'] == 'add') {

        $message = "اطلاعیه با موفقیت ثبت شد. ✅";

    } elseif ($_GET['success'] == 'edit') {

        $message = "اطلاعیه با موفقیت ویرایش شد. ✅";

    } elseif ($_GET['success'] == 'delete') {

        $message = "اطلاعیه با موفقیت حذف شد. ✅";
    }
}


// ==================================================
// حذف اطلاعیه
// ==================================================

if (isset($_GET['delete_id'])) {

    $delete_id = (int) $_GET['delete_id'];

    $sql_delete = "DELETE FROM announcements
                   WHERE id='$delete_id'";

    if (mysqli_query($conn, $sql_delete)) {

        header("Location: admin_announcements.php?success=delete");
        exit();

    } else {

        $message = "خطا در حذف اطلاعیه.";
    }
}


// ==================================================
// دریافت اطلاعیه برای ویرایش
// ==================================================

$edit_data = null;

if (isset($_GET['edit_id'])) {

    $edit_id = (int) $_GET['edit_id'];

    $sql_edit = "SELECT *
                 FROM announcements
                 WHERE id='$edit_id'
                 LIMIT 1";

    $result_edit = mysqli_query(
        $conn,
        $sql_edit
    );

    if (
        $result_edit &&
        mysqli_num_rows($result_edit) > 0
    ) {

        $edit_data = mysqli_fetch_assoc(
            $result_edit
        );
    }
}


// ==================================================
// دریافت اطلاعیه‌ها
// ==================================================

$sql_announcements = "SELECT *
                      FROM announcements
                      ORDER BY id DESC";

$result_announcements = mysqli_query(
    $conn,
    $sql_announcements
);

?>


<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        مدیریت اطلاعیه‌ها
    </title>


    <link rel="stylesheet"
          href="style.css">


    <!-- ==================================================
         Summernote
         ================================================== -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">


    <style>

        /* ==================================================
           ظاهر ویرایشگر
           ================================================== */

        .note-editor {

            direction: rtl;

            text-align: right;

            margin-top: 10px;

        }


        .note-editable {

            min-height: 250px;

            direction: rtl;

            text-align: right;

            font-family: Tahoma, Arial, sans-serif;

            font-size: 16px;

            line-height: 2;

        }


        .announcement-content {

            direction: rtl;

            text-align: right;

            line-height: 2;

        }


        .announcement-content p {

            margin: 8px 0;

        }


        .announcement-content ul,
        .announcement-content ol {

            padding-right: 30px;

        }


        /* ==================================================
           منوی کوچک ایموجی
           فقط برای دکمه داخل نوار ابزار
           ================================================== */

        .emoji-menu {

            display: none;

            position: absolute;

            top: 38px;

            right: 0;

            width: 250px;

            padding: 8px;

            background: #ffffff;

            border: 1px solid #ccc;

            border-radius: 8px;

            box-shadow: 0 4px 12px rgba(0,0,0,0.15);

            z-index: 99999;

            direction: rtl;

        }


        .emoji-menu.show {

            display: block;

        }


        .emoji-item {

            width: 38px;

            height: 38px;

            padding: 0;

            margin: 2px;

            border: none;

            background: transparent;

            border-radius: 6px;

            font-size: 21px;

            cursor: pointer;

        }


        .emoji-item:hover {

            background: #f1eadf;

        }

    </style>

</head>


<body>


<header>

    <img src="images/head.jpg"
         alt="تصویر مسجد"
         class="header-image">


    <div class="header-content">

        <h1>
            مدیریت اطلاعیه‌ها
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

    <div class="admin-announcements">


        <?php if ($message != "") { ?>

            <div class="admin-announcement-message">

                <?php
                    echo $message;
                ?>

            </div>

        <?php } ?>


        <?php if ($edit_data) { ?>


        <!-- ==================================================
             فرم ویرایش
             ================================================== -->

        <h2>
            ✏️ ویرایش اطلاعیه
        </h2>


        <form method="POST"
              class="admin-announcement-form"
              id="editAnnouncementForm">


            <input
                type="hidden"
                name="id"
                value="<?php
                    echo $edit_data['id'];
                ?>"
            >


            <p>

                <label>
                    عنوان اطلاعیه:
                </label>

                <br>

                <input
                    type="text"
                    name="title"
                    value="<?php
                        echo htmlspecialchars(
                            $edit_data['title']
                        );
                    ?>"
                    required
                >

            </p>


            <p>

                <label>
                    متن اطلاعیه:
                </label>

                <br>


                <textarea
                    name="content"
                    id="announcement-editor"
                    rows="10"
                    required
                ><?php

                    echo htmlspecialchars(
                        $edit_data['content']
                    );

                ?></textarea>

            </p>


            <button
                type="submit"
                name="edit_announcement"
                class="btn"
            >

                💾 ذخیره تغییرات

            </button>


            <a
                href="admin_announcements.php"
                class="btn"
            >

                ❌ انصراف

            </a>


        </form>


        <?php } else { ?>


        <!-- ==================================================
             فرم افزودن
             ================================================== -->

        <h2>
            📢 افزودن اطلاعیه جدید
        </h2>


        <form method="POST"
              class="admin-announcement-form"
              id="addAnnouncementForm">


            <p>

                <label>
                    عنوان اطلاعیه:
                </label>

                <br>

                <input
                    type="text"
                    name="title"
                    required
                >

            </p>


            <p>

                <label>
                    متن اطلاعیه:
                </label>

                <br>


                <textarea
                    name="content"
                    id="announcement-editor"
                    rows="10"
                    required
                ></textarea>

            </p>


            <button
                type="submit"
                name="add_announcement"
                class="btn"
            >

                ➕ ثبت اطلاعیه

            </button>


        </form>


        <?php } ?>


        <hr>


        <!-- ==================================================
             فهرست اطلاعیه‌ها
             ================================================== -->

        <h2>
            📋 فهرست اطلاعیه‌ها
        </h2>


        <div class="admin-announcements-table-box">


            <table class="admin-announcements-table">


                <tr>

                    <th>
                        ردیف
                    </th>

                    <th>
                        عنوان
                    </th>

                    <th>
                        متن اطلاعیه
                    </th>

                    <th>
                        تاریخ ثبت
                    </th>

                    <th>
                        عملیات
                    </th>

                </tr>


                <?php

                if (
                    mysqli_num_rows(
                        $result_announcements
                    ) > 0
                ) {

                    while (
                        $announcement =
                        mysqli_fetch_assoc(
                            $result_announcements
                        )
                    ) {

                ?>


                <tr>


                    <td>

                        <?php
                            echo $announcement['id'];
                        ?>

                    </td>


                    <td>

                        <?php
                            echo htmlspecialchars(
                                $announcement['title']
                            );
                        ?>

                    </td>


                    <td>

                        <div class="announcement-content">

                            <?php
                                echo $announcement['content'];
                            ?>

                        </div>

                    </td>


                    <td>

                        <?php

                            echo jalali_date(
                                $announcement['created_at']
                            );

                        ?>

                    </td>


                    <td class="admin-announcement-actions">


                        <a
                            href="admin_announcements.php?edit_id=<?php echo $announcement['id']; ?>"
                            class="btn"
                        >

                            ✏️ ویرایش

                        </a>


                        <a
                            href="admin_announcements.php?delete_id=<?php echo $announcement['id']; ?>"
                            class="btn"
                            onclick="return confirm('آیا از حذف این اطلاعیه مطمئن هستید؟');"
                        >

                            🗑 حذف

                        </a>


                    </td>


                </tr>


                <?php

                    }

                } else {

                ?>


                <tr>

                    <td colspan="5">

                        هنوز اطلاعیه‌ای ثبت نشده است.

                    </td>

                </tr>


                <?php

                }

                ?>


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



<!-- ==================================================
     jQuery
     ================================================== -->

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js">
</script>



<!-- ==================================================
     Summernote
     ================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js">
</script>



<script>


// ==================================================
// دکمه ایموجی داخل نوار ابزار Summernote
// ==================================================

function emojiButton(context) {

    var ui = $.summernote.ui;


    var button = ui.button({

        contents: '😊',

        tooltip: 'ایموجی',

        click: function () {

            var $button = $(this);

            var $menu = $button.parent().find('.emoji-menu');


            // اگر منو قبلاً ساخته شده، فقط باز/بسته شود

            if ($menu.length) {

                $menu.toggleClass('show');

                return;
            }


            // لیست ایموجی‌ها

            var emojis = [

                '😊',
                '🙂',
                '😂',
                '😍',
                '🥰',
                '😘',

                '❤️',
                '💚',
                '💙',
                '💜',
                '🤍',

                '🌹',
                '🌸',
                '🌺',
                '🌿',
                '🍃',

                '🕌',
                '📖',
                '📢',
                '✨',
                '⭐',

                '🎁',
                '🏆',
                '🎉',
                '👏',
                '🙏',

                '🤲',
                '💐',
                '☀️',
                '🌙',
                '☘️',

                '✅',
                '❌',
                '⚠️',
                '📌',
                '🔔'

            ];


            var menu = $('<div class="emoji-menu"></div>');


            // ساخت دکمه‌های ایموجی

            emojis.forEach(function (emoji) {

                var item = $(
                    '<button type="button" class="emoji-item"></button>'
                );


                item.text(emoji);


                /*
                 * جلوگیری از خارج شدن مکان‌نما
                 * هنگام کلیک روی ایموجی
                 */

                item.on('mousedown', function (event) {

                    event.preventDefault();

                });


                item.on('click', function () {

                    context.invoke(
                        'editor.insertText',
                        emoji
                    );


                    menu.removeClass('show');

                });


                menu.append(item);

            });


            /*
             * منو نسبت به دکمه قرار می‌گیرد
             */

            $button.parent().css(
                'position',
                'relative'
            );


            $button.parent().append(menu);


            menu.addClass('show');

        }

    });


    return button.render();

}



// ==================================================
// راه‌اندازی Summernote
// ==================================================

$(document).ready(function () {


    $('#announcement-editor').summernote({

        height: 300,

        direction: 'rtl',

        lang: 'en-US',

        placeholder:
            'متن اطلاعیه را اینجا وارد کنید...',


        toolbar: [

            ['style', [
                'style'
            ]],

            ['font', [
                'bold',
                'italic',
                'underline',
                'clear'
            ]],

            ['fontname', [
                'fontname'
            ]],

            ['fontsize', [
                'fontsize'
            ]],

            ['color', [
                'color'
            ]],

            ['para', [
                'ul',
                'ol',
                'paragraph'
            ]],

            ['insert', [
                'link',
                'emojiButton'
            ]],

            ['view', [
                'undo',
                'redo',
                'fullscreen'
            ]]

        ],


        // ثبت دکمه سفارشی ایموجی

        buttons: {

            emojiButton: emojiButton

        }

    });


    // ==================================================
    // قبل از ارسال فرم
    // محتوای Summernote داخل textarea قرار می‌گیرد.
    // ==================================================

    $('.admin-announcement-form').on(
        'submit',
        function () {

            $('#announcement-editor').val(
                $('#announcement-editor').summernote('code')
            );

        }
    );


    // ==================================================
    // بستن منوی ایموجی با کلیک بیرون
    // ==================================================

    $(document).on('click', function (event) {

        if (
            !$(event.target).closest('.emoji-menu').length &&
            !$(event.target).closest('.note-btn').length
        ) {

            $('.emoji-menu').removeClass('show');

        }

    });


});

</script>


</body>

</html>

