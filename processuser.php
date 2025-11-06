<?php
    include "./header.php";

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = null;
    $confirm = null;

    if (isset($_POST['password'])) {
        $password = $_POST['password'];
        $confirm = $_POST['confirm'];

        if ($password !== $confirm) {
            header('Location: ./edituser.php');
            die("Passwords don't match!");
        }
    }

    if ($username === '' or $password === '') {
        header('Location: ./edituser.php');
        die("No empty strings!");
    }

    $userId = $_SESSION['LOGGED_IN'];

    $updateUsernameQuery = "UPDATE user SET username = ? WHERE id = ?";
    $updateUsername = $connection->prepare($updateUsernameQuery);
    $updateUsername->bind_param('si', $username, $userId);
    $updateUsername->execute();

    if (isset($_POST['ChangePassword']) and $_POST['ChangePassword'] === 'true') {
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateUsernameQuery = "UPDATE user SET password = ? WHERE id = ?";
        $updateUsername = $connection->prepare($updateUsernameQuery);
        $updateUsername->bind_param('si', $newPassword, $userId);
        $updateUsername->execute();
    }

    session_destroy();
    
    header('Location: ./login.php');




    ?>
