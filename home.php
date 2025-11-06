<?php 
    include "./header.php";

    if (!isset($_SESSION['LOGGED_IN'])) {
        header('Location: ./login.php');
        die();
    }
    
    $userId = $_SESSION['LOGGED_IN'] ? $_SESSION['LOGGED_IN'] : null;


    $getUserFromId = "SELECT u.* FROM user u WHERE u.id LIKE ?";
    $getUser=$connection->prepare($getUserFromId);
    $getUser->bind_param("s", $userId);
    $getUser->execute();
    $fetched=$getUser->get_result()->fetch_all(MYSQLI_ASSOC);
    $foundUser=empty($fetched) ? null : $fetched[0];

    if (!$foundUser) {
        die();
    }

    $classId = $foundUser['class_id'];

    $getClassFromId = "SELECT c.* FROM class c WHERE c.id LIKE ?";
    $getClass=$connection->prepare($getClassFromId);
    $getClass->bind_param("s", $classId);
    $getClass->execute();
    $fetched=$getClass->get_result()->fetch_all(MYSQLI_ASSOC);
    $foundClass=empty($fetched) ? null : $fetched[0];

    if (!$foundClass) {
        die();
    }

    $getStatFromId = "SELECT s.* FROM stat s WHERE s.class_id LIKE ?";
    $getStat=$connection->prepare($getStatFromId);
    $getStat->bind_param("s", $classId);
    $getStat->execute();
    $fetched=$getStat->get_result()->fetch_all(MYSQLI_ASSOC);
    $foundStats=empty($fetched) ? null : $fetched;

    if (!$foundStats) {
        die();
    }

    





    ?>

    <html>
        <body>
            <div class="ProfileAndUsername">
                <div class="ProfilePicContainer">
                    <?php echo "<img class='profilepic' src='" . $foundUser['profile_pic'] . "'/>"; ?>
                </div>
                <h1><?php echo "Welcome " . $foundUser['username']; ?></h1>
            </div>
            <h2><?php echo "Class: " . $foundClass['name']; ?></h2>
            <?php
                foreach($foundStats as $foundStat)
                echo "<div><p>" 
                        . $foundStat['name'] . ": " . $foundStat['value'] . 
                    "</p></div>";
            ?>
            <a href="./edituser.php"><button>Edit User</button></a>
        </body>
        <link rel="stylesheet" href="./home.css">
    <html> 