<?php
    $data = ["cara", "coroa"];
    session_start();

    if(isset($_POST["flip"])){
        $result = rand(0,1);

        if($result == $_POST["chosen_side"]){
            $_SESSION["consecutive_wins"] += 1;

            if($_SESSION["consecutive_wins"] > $_SESSION["record"]){
                $_SESSION["record"] = $_SESSION["consecutive_wins"];
            }

        } else {
            $_SESSION["consecutive_wins"] = 0;
        }

    } else {
        $result = 0;
        $_SESSION["consecutive_wins"] = 0;
        $_SESSION["record"] = 0;
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coin Flip</title>
</head>
<body>
    <div class="container">
        <div>Consecutive Wins: <?php echo "{$_SESSION["consecutive_wins"]}"; ?> 
        Record: <?php echo "{$_SESSION["record"]}"; ?> </div>
        <form action="index.php" method="POST" class="machine">
            <figure class="coin">
                <?php
                echo "{$data[$result]}";
                ?>
            </figure>
            <div class="select-side">
                <label><input type="radio" name="chosen_side" value="0" required>Cara</label>
                <label><input type="radio" name="chosen_side" value="1">Coroa</label>
            </div>
            <button class="flip-button" name="flip">Flip</button>
        </form>
    </div>
</body>
</html>