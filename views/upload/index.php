<?php
require_once "../../pdo_and_utils/pdo.php";
require_once "../../pdo_and_utils/utils.php";

session_start();

if(!isset($_SESSION["user"])) {
    header("Location: ../logout/");
    return;
}

    
if(isset($_FILES["csvFile"])) {

    if($_FILES["csvFile"]["error"] > 0) {
        $_SESSION["upload_error"] = "Имаше проблем с качването на файла";
        header("Location: ../upload/");
        return;
    }
    else {
        $filename = $_FILES["csvFile"]["name"];

        $user_id = getUserId($_SESSION["user"], $pdo);

        if(file_exists("../../store_csv_files/" . $filename)) {
            $table_id = getTableId($filename, $pdo);

            $third_query="SELECT user_id FROM tables_users 
                            WHERE table_id = :table_id
                            AND user_id = :user_id";

            $thirdstmt = $pdo->prepare($third_query);
            $thirdstmt->execute(array(
                ':table_id' => $table_id,
                ':user_id' => $user_id
            ));
            $row = $thirdstmt->fetch(PDO::FETCH_ASSOC);

            if($row !== FALSE) {
                $_SESSION["file_is_present"] = "Вече си качил файл с това име";
                header("Location: ../upload/");
                return;
            }
            else {
                addTableUserEntry($user_id, $table_id, $pdo);

                $_SESSION["file_added"] = "Файлът е добавен успешно";
                header("Location: ../upload/");
                return;
            }
        }
        else {
            move_uploaded_file($_FILES["csvFile"]["tmp_name"], "../../store_csv_files/" . $filename);

            $query = "INSERT INTO table_names (file_name)
                        VALUES (:file_name)";
            $stmt = $pdo->prepare($query);
            $stmt->execute(array(
                ':file_name' => $filename
            ));

            $table_id = getTableId($filename, $pdo);

            addTableUserEntry($user_id, $table_id, $pdo);

            $_SESSION["file_added"] = "Файлът е добавен успешно";
            header("Location: ../upload/");
            return;
        }
    }
}

?>

<head>
    <meta charset="UTF8">
    <link href="../../styles/upload.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="../home/" >Начало</a></li>
                <li><a href="index.php">Качи таблица</a></li>
                <li><a href="../profile/">Профил</a></li>
            </ul>
        </nav>
        <button onclick="window.location.href='../logout/'">Изход</button>
    </header>

    <?php
        if(isset($_SESSION["upload_error"])) {
            echo '<p id="upload_error">'.$_SESSION["upload_error"]."</p>";
            unset($_SESSION["upload_error"]);
        }

        if(isset($_SESSION["file_is_present"])) {
            echo '<p id="already_uploaded">'.$_SESSION["file_is_present"]."</p>";
            unset($_SESSION["file_is_present"]);
        }

        if(isset($_SESSION["file_added"])) {
            echo '<p id="success">'.$_SESSION["file_added"]."</p>";
            unset($_SESSION["file_added"]);
        }
    ?>

    <h2>Качи файл в CSV формат</h2>
    <form method="post" enctype="multipart/form-data">
        <p><input type="file" name="csvFile" accept=".csv" required></p>
        <button type="submit">Качи таблица</button>
    </form>

</body>