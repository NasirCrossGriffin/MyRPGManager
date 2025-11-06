<?php
    include "./header.php";
    ?>

    <html>
        <div>
            <form action="./authenticate.php" method="POST" submit="submit">
                <div>
                    <label for="username">Username: </label>
                    <input type="text" name="username" />
                </div>
                <div>
                    <label for="password">Password: </label>
                    <input type="password" name="password" />
                </div>
                <input type="submit" name="submit" value="Log In">
            </form>
        </div>
    </html>
