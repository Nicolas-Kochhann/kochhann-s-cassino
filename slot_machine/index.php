<?php

$dados = array("emoji1.png","emoji2.png","emoji3.png");
session_start();

if(isset($_POST["roll"])){
    $result1 = rand(0, 2);
    $result2 = rand(0, 2);
    $result3 = rand(0, 2);

    if($result1 == $result2 and $result1 == $result3){
        $_SESSION["score"] += 10;
    } else {
        $_SESSION["score"] -= 5;
    }

} else {
    $result1 = 2;
    $result2 = 2;
    $result3 = 2;

    $_SESSION["score"] = 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kochhann`s Slot-Machine</title>
    <link rel="stylesheet" href="style.css">
     <link rel="icon" type="image/x-icon" href="cassino-icon.png">
</head>
<body>
    <div class="container">
        <?php
            echo "<div class='score'>Score: {$_SESSION['score']}</div>";
        ?>
        <form method="POST" action="index.php" class="machine">
            <div class="emotes">
                <?php
                echo 
                "<figure><img src='{$dados[$result1]}'></figure>
                <figure><img src='{$dados[$result2]}'></figure>
                <figure><img src='{$dados[$result3]}'></figure>";
                ?>
            </div>
            <button name="roll" class="roll-button">Roll</button>
        </form>
    </div>
</body>
</html>