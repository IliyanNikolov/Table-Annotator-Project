<?php
require_once "../../pdo_and_utils/pdo.php";
require_once "../../pdo_and_utils/utils.php";

session_start();

if(!isset($_SESSION["user"])) {
    header("Location: ../logout/");
    return;
}

$user_id = getUserId($_SESSION["user"], $pdo);

$query = "SELECT table_names.file_name 
            FROM table_names
            JOIN tables_users ON table_names.table_id = tables_users.table_id
            JOIN users ON tables_users.user_id = users.user_id
            WHERE users.user_id = :user_id;";
$stmt = $pdo->prepare($query);
$stmt->execute(array(
    ':user_id' => $user_id
));

?>

<head>
    <meta charset="UTF8">
    <link href="../../styles/home.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php" >Начало</a></li>
                <li><a href="../upload/">Качи таблица</a></li>
                <li><a href="../profile/">Профил</a></li>
            </ul>
        </nav>
        <button onclick="window.location.href='../logout/'">Изход</button>
    </header>

    <?php
        if(isset($_GET["file_name"]) && !file_exists("../../store_csv_files/" . $_GET["file_name"])) {
            echo '<p id="query_error">Има грешка в заявката</p>';
        }
    ?>

    <h2>Моите таблици</h2>

    <?php

        echo('<table border="1">'."<br>");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>";
            echo(htmlentities($row['file_name']));
            echo("</td><td>");
            echo('<a href="index.php?file_name='.$row['file_name'].'">Виж</a>');
            echo("</td></tr>\n");
        }
        echo('</table>'."<br>");

        if(isset($_GET["file_name"]) && file_exists("../../store_csv_files/" . $_GET["file_name"])) {
            echo '<p id="table_name">Таблицата '.$_GET["file_name"].":</p>";

            $csvFile = fopen("../../store_csv_files/" . $_GET["file_name"], "r");

            echo '<table border="1">';
            while (($data = fgetcsv($csvFile, 1000, ",")) !== FALSE) {
                echo '<tr>';
                foreach ($data as $value) {
                    echo '<td>' . htmlspecialchars($value) . '</td>';
                }
                echo '</tr>';
            }
            echo '</table>';

            fclose($csvFile);
        }
            
    ?>

    
</body>
