<?php
    include "./header.php";

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    if ($username && $password) {
        echo $username . "<br/>";
        echo $password;
        $getUser = "SELECT u.* FROM user u WHERE u.username LIKE ?";
        $getUserQuery = $connection->prepare($getUser);
        $getUserQuery->bind_param("s", $username);
        $getUserQuery->execute();
        $fetched = $getUserQuery->get_result()->fetch_all(MYSQLI_ASSOC);
        $foundUser = empty($fetched) ? null : $fetched[0];
        if ($foundUser === null) {
            echo "<script>console.log('User not found')</script>";
            die();
            //header('Location: MyRPGManager/login.php');
        }

        if (password_verify($password, $foundUser['password'])) {
            echo "<script>console.log('Authentication successful')</script>";
            $_SESSION['LOGGED_IN'] = $foundUser['id'];
            header('Location: ./home.php');
        } else {
            //header('Location: MyRPGManager/login.php')
            echo "<script>console.log('Wrong Password')</script>";
            header('Location: ./login.php');
            die();
        }
    } else {
        "<script>console.log('POST failed')</script>";
    }





    ?>

