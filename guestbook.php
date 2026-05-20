<?php

session_start();

// DATABASE CONNECTION

$host = "localhost";
$dbname = "guestbook";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// HANDLE FORM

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

            $stmt = $conn->prepare(
                    "INSERT INTO comments (email, name, text)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                    "sss",
                    $email,
                    $name,
                    $text
            );

            $stmt->execute();

            $stmt->close();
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

                        <button
                                type="submit"
                                class="btn btn-primary"
                        >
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

                    <?php

                    $sql = "SELECT * FROM comments
                            ORDER BY created_at DESC";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {

                        while ($row = $result->fetch_assoc()) {

                            echo "<div class='card mb-3'>";
                            echo "<div class='card-body'>";

                            echo "<h5>"
                                    . htmlspecialchars($row['name'])
                                    . "</h5>";

                            echo "<p><b>Email:</b> "
                                    . htmlspecialchars($row['email'])
                                    . "</p>";

                            echo "<p>"
                                    . htmlspecialchars($row['text'])
                                    . "</p>";

                            echo "<small>"
                                    . htmlspecialchars($row['created_at'])
                                    . "</small>";

                            echo "</div>";
                            echo "</div>";
                        }
                    }

                    $conn->close();

                    ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>