<?php
require_once "../../pdo_and_utils/pdo.php";
require_once "../../pdo_and_utils/utils.php";
session_start();

if(!isset($_SESSION["user"])) {
    header("Location: ../logout/");
    return;
}

if(isset($_POST["new_email"]) && isset($_POST["current_password"])) {
    $_SESSION["update_info"] = "display:block;";

    $isUserPresent = checkIfUserExists($_SESSION["user"], $_POST["current_password"], $pdo);

    if($isUserPresent) {
        $isEmailPresent = checkIfUserEmailExists($_POST["new_email"], $pdo);

        if($isEmailPresent) {
            $_SESSION["new_email_error"] = "Вече има регистриран потребител с този имейл";
            header("Location: ../profile/");
            return;
        }
        else {
            $email_query = "UPDATE users SET email=:new_email
                             WHERE email=:old_email
                             AND password=:current_password";
            
            $stmt = $pdo->prepare($email_query);
            $stmt->execute(array(
                ':new_email' => $_POST["new_email"],
                ':old_email' => $_SESSION["user"],
                ':current_password' => $_POST["current_password"]
            ));

            $_SESSION["user"] = $_POST["new_email"];
            $_SESSION["change_email"] = "Имейлът ти е променен";
            header("Location: ../profile/");
            return;
        }
    }
    else {
        $_SESSION["error_email"] = "Грешна парола";
        header("Location: ../profile/");
        return;
    }
}

if(isset($_POST["old_password"]) && isset($_POST["new_password"])) {
    $_SESSION["update_info"] = "display:block;";

    $isUserPresent = checkIfUserExists($_SESSION["user"], $_POST["old_password"], $pdo);
    
    if($isUserPresent) {
        $password_query = "UPDATE users SET password=:new_password
                            WHERE email=:email
                            AND password=:old_password";
        
        $stmt = $pdo->prepare($password_query);
        $stmt->execute(array(
            ':new_password' => $_POST["new_password"],
            ':email' => $_SESSION["user"],
            ':old_password' => $_POST["old_password"]
        ));

        $_SESSION["change_password"] = "Паролата ти е променена";
        header("Location: ../profile/");
        return;
    }
    else {
        $_SESSION["error_password"] = "Грешна парола";
        header("Location: ../profile/");
        return;
    }
}

$query_username_email="SELECT email, username FROM users 
                        WHERE email = :email";

$stmt = $pdo->prepare($query_username_email);
$stmt->execute(array(
    ':email' => $_SESSION["user"]));

$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<head>
    <meta charset="UTF8">
    <link href="../../styles/profile.css" rel="stylesheet">
    <script src="../../scripts/profile.js" defer></script>
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="../home/" >Начало</a></li>
                <li><a href="../upload/">Качи таблица</a></li>
                <li><a href="index.php">Профил</a></li>
            </ul>
        </nav>
        <button onclick="window.location.href='../logout/'">Изход</button>
    </header>
    
    <article>
        <h2>Моите данни</h2>
        <p>Потребителско име: <?php echo $user_data["username"]?></p>
        <p>Имейл: <?php echo $user_data["email"]?></p>
    </article>

    <button id="changing_button" onclick="toggleForm()">Промяна на информацията</button>
    
    <?php
        if(isset($_SESSION["new_email_error"])) {
            echo '<p id="new_email_error">'.$_SESSION["new_email_error"]."</p>";
            unset($_SESSION["new_email_error"]);
        }

        if(isset($_SESSION["change_email"])) {
            echo '<p id="change_email">'.$_SESSION["change_email"]."</p>";
            unset($_SESSION["change_email"]);
        }

        if(isset($_SESSION["error_email"])) {
            echo '<p id="error_email">'.$_SESSION["error_email"]."</p>";
            unset($_SESSION["error_email"]);
        }

        if(isset($_SESSION["change_password"])) {
            echo '<p id="change_password">'.$_SESSION["change_password"]."</p>";
            unset($_SESSION["change_password"]);
        }

        if(isset($_SESSION["error_password"])) {
            echo '<p id="error_password">'.$_SESSION["error_password"]."</p>";
            unset($_SESSION["error_password"]);
        }
    ?>

    <article id="update_info"
    style=<?php if(isset($_SESSION["update_info"])) {
                    echo $_SESSION["update_info"];
                    unset($_SESSION["update_info"]);
                }
                else{
                    echo '"display: none;"';
                }?>>
        
        <form method="post">
            <h2>Промяна на имейла</h2>
            <p><input type="email" name="new_email" placeholder="Нов имейл" required></p>
            <p><input type="password" name="current_password" placeholder="Парола" required minlength="6" maxlength="64"></p>
            <button type="submit">Запази</button>
        </form>

        <form method="post">
            <h2>Промяна на паролата</h2>
            <p><input type="password" name="old_password" placeholder="Стара парола" required minlength="6" maxlength="64"></p>
            <p><input type="password" name="new_password" placeholder="Нова парола" required minlength="6" maxlength="64"></p>
            <button type="submit">Запази</button>
        </form>
    </article>
    
</body>

