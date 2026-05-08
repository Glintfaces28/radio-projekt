<?php

require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    
    $password = password_hash(
        $_POST["password"],
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare("
        INSERT INTO users
        (email, password)
        VALUES
        (?, ?)
    ");

    $stmt->execute([
        $email,
        $password
    ]);

    echo "User registered!";
}

?>

<form method="post">

    <input
        type="email"
        name="email"
        placeholder="Email"
    >

    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Password"
    >

    <br><br>

    <button type="submit">
        Register
    </button>

</form>