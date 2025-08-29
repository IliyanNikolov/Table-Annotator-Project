<?php
require_once "../../pdo_and_utils/pdo.php";
require_once "../../pdo_and_utils/utils.php";

session_start();
if(isset($_POST["email"]) && isset($_POST["password"])){
    $isUserPresent = checkIfUserExists($_POST["email"], $_POST["password"], $pdo);
    
    if($isUserPresent){
        $_SESSION["user"]=$_POST["email"];
        header("Location: ../home/");
        return;
    }
    else {
        $_SESSION["error"] = "Няма потребител с този имейл или паролата е грешна";
        header("Location: index.php");
        return;
    }
}

?>

<head>
    <meta charset="UTF8">
    <title>Вход в системата</title>
    <link href="../../styles/login.css" rel="stylesheet">
</head>

<body>
    <?php
        if(isset($_SESSION["error"])) {
            echo '<p id="error">'.$_SESSION["error"]."</p>";
            unset($_SESSION["error"]);
        }

        if(isset($_SESSION["registration"])) {
            echo '<p id="success">'.$_SESSION["registration"]."</p>";
            unset($_SESSION["registration"]);
        }
    ?>
    
    <header>
        <h1>Вход</h1>
    </header>
    
    <article>
        <form method="post">
            <p><input type="email" name="email" placeholder="Имейл" required></p>
            <p><input type="password" name="password" placeholder="Парола" required></p>
            <button type="submit">Влез</button>
        </form>
    </article>
    
    <footer>
        <p><a href="../signup/">Регистрирай се</a></p>
    </footer>
    
</body>