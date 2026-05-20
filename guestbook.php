<?php
// TODO 1: PREPARING ENVIRONMENT
session_start();

// TODO 3: CODE by REQUEST METHODS

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
            isset($_POST['email']) &&
            isset($_POST['name']) &&
            isset($_POST['text'])
    ) {

        $email = trim($_POST['email']);
        $name = trim($_POST['name']);
        $text = trim($_POST['text']);

        if (
                !empty($email) &&
                !empty($name) &&
                !empty($text) &&
                filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {

            $date = date("Y-m-d H:i:s");

            $data = [
                    $email,
                    $name,
                    $text,
                    $date
            ];

            $file = fopen("comments.csv", "a");

            fputcsv($file, $data);

            fclose($file);
        }
    }
}
?>

<!DOCTYPE html>
<html>

<?php require_once 'sectionHead.php'; ?>

<body>

<div class="container">

    <?php require_once 'sectionNavbar.php'; ?>

    <br>

    <div class="card card-primary">

        <div class="card-header bg-primary text-light">
            GuestBook form
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-sm-6">

                    <!-- TODO: create guestBook html form -->

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    required
                            >
                        </div>

                        <div class="mb-3">
                            <label>Name</label>
                            <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    required
                            >
                        </div>

                        <div class="mb-3">
                            <label>Text</label>
                            <textarea
                                    name="text"
                                    class="form-control"
                                    required
                            ></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Send
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <br>

    <div class="card card-primary">

        <div class="card-header bg-body-secondary text-dark">
            Comments
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-sm-6">

                    <!-- TODO: render guestBook comments -->

                    <?php

                    if (file_exists("comments.csv")) {

                        $file = fopen("comments.csv", "r");

                        while (($data = fgetcsv($file)) !== false) {

                            echo "<div class='card mb-3'>";
                            echo "<div class='card-body'>";

                            echo "<h5>" . htmlspecialchars($data[1]) . "</h5>";

                            echo "<p><b>Email:</b> "
                                    . htmlspecialchars($data[0]) .
                                    "</p>";

                            echo "<p>"
                                    . htmlspecialchars($data[2]) .
                                    "</p>";

                            echo "<small>"
                                    . htmlspecialchars($data[3]) .
                                    "</small>";

                            echo "</div>";
                            echo "</div>";
                        }

                        fclose($file);
                    }

                    ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>