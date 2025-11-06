<?php
    include "./header.php";

    if (!isset($_SESSION['LOGGED_IN'])) {
        header('Location: ./login.php');
        die();
    }

    $userId = $_SESSION['LOGGED_IN'];

    $getUserQuery = "SELECT * FROM user WHERE id LIKE ?";
    $getUser = $connection->prepare($getUserQuery);
    $getUser->bind_param("s", $userId);
    $getUser->execute();
    $fetched=$getUser->get_result()->fetch_all(MYSQLI_ASSOC);
    $foundUser=empty($fetched) ? null : $fetched[0];



    ?>

    <html>
        <body>
            <div>
                <form action="./processuser.php" method="POST">
                    <div class="EditUsername" >
                        <label for="username">New Username: </label>
                        <?php echo "<input class='username' name='username' value='" . $foundUser['username'] ."'/>" ?>
                    </div>
                    <button class="TogglePassword">Toggle Change Password</button>
                    <div>
                        <input class="submit" type="submit" />
                        <input name="ChangePassword" class="ChangePassword" value="false" hidden />
                    </div>
                </form>
            </div>
        </body>
        <script src="./edituser.js"></script>
    </html>
    
