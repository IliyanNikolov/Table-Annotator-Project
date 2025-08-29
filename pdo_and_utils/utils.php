<?php

function checkIfUserExists($email, $password, $pdo) {
    $query="SELECT user_id FROM users 
             WHERE email = :email
             AND password = :password";

    $stmt = $pdo->prepare($query);
    $stmt->execute(array(
        ':email' => $email,
        ':password' => $password));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row !== FALSE;
}

function checkIfUserEmailExists($email, $pdo) {
    $query="SELECT user_id FROM users 
             WHERE email = :email";

    $stmt = $pdo->prepare($query);
    $stmt->execute(array(
        ':email' => $email));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row !== FALSE;
}

function getUserId($email, $pdo) {
    $query = "SELECT user_id FROM users
                WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(array(
        ':email' => $email
    ));
    return $stmt->fetch(PDO::FETCH_ASSOC)["user_id"];
}

function getTableId($filename, $pdo) {
    $query = "SELECT table_id FROM table_names
                WHERE file_name = :file_name";
    $stmt = $pdo->prepare($query);
    $stmt->execute(array(
    ':file_name' => $filename
    ));
    return $stmt->fetch(PDO::FETCH_ASSOC)["table_id"];
}

function addTableUserEntry($user_id, $table_id, $pdo) {
    $query = "INSERT INTO tables_users (user_id, table_id)
                VALUES (:user_id, :table_id)";
    $stmt = $pdo->prepare($query);
    $stmt->execute(array(
        ':user_id' => $user_id,
        ':table_id' => $table_id
    ));
}


?>