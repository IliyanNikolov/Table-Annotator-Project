<?php
require_once "../../pdo_and_utils/pdo.php";
require_once "../../pdo_and_utils/utils.php";

session_start();
if(isset($_POST["email"]) && isset($_POST["password"]) && isset($_POST["username"])) {

    $isEmailPresent = checkIfUserEmailExists($_POST["email"], $pdo);
    
    if ($isEmailPresent) {
        $_SESSION["reg_error"] = "Вече има регистриран потребител с този имейл";
        header("Location: ../signup/");
        return;
    }
    else {
        $query = "INSERT INTO users (email, password, username)
                    VALUES (:email, :password, :username)";
        $stmt = $pdo->prepare($query);
        $stmt->execute(array(
            ':email' => $_POST["email"],
            ':password' => $_POST["password"],
            ':username' => $_POST["username"]
        ));
        $_SESSION["registration"] = "Успешна регистрация";
        header("Location: ../login/");
        return;
    }

}

?>



<head>
    <meta charset="UTF-8">
    <title>Регистрация в системата</title>
    <link href="../../styles/signup.css" rel="stylesheet">
</head>
<body>
    <header>
        <h1>Регистрация</h1>
    </header>

    <?php
        if(isset($_SESSION["reg_error"])) {
            echo '<p id="reg_error">'.$_SESSION["reg_error"]."</p>";
            unset($_SESSION["reg_error"]);
        }
    ?>

    <article>
        <form method="post">
            <p><input type="email" name="email" placeholder="Имейл" required></p>
            <p><input type="password" name="password" placeholder="Парола" required minlength="6" maxlength="64"></p>
            <p><input type="text" name="username" placeholder="Потребителско име" required maxlength="255"></p>
            <button type="submit">Регистрация</button>
        </form>
    </article>
    
    <footer>
        <p>Имаш регистрация? <a href="../login/">Влез в профила си</a></p>
    </footer>

</body>
