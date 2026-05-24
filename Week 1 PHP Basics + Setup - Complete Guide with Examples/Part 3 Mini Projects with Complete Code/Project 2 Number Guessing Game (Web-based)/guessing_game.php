<?php
session_start();

// Initialize game
if (!isset($_SESSION['number'])) {
    $_SESSION['number'] = rand(1, 100);
    $_SESSION['attempts'] = 0;
    $_SESSION['message'] = "I'm thinking of a number between 1 and 100.";
}

// Handle guess submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guess'])) {
    $guess = (int)$_POST['guess'];
    $_SESSION['attempts']++;
    $target = $_SESSION['number'];
    
    if ($guess < $target) {
        $_SESSION['message'] = "Too low! Try again.";
    } elseif ($guess > $target) {
        $_SESSION['message'] = "Too high! Try again.";
    } else {
        $_SESSION['message'] = "🎉 Congratulations! You guessed it in {$_SESSION['attempts']} attempts!";
        // Reset game
        unset($_SESSION['number']);
        unset($_SESSION['attempts']);
    }
}

// Handle reset
if (isset($_POST['reset'])) {
    session_destroy();
    session_start();
    $_SESSION['number'] = rand(1, 100);
    $_SESSION['attempts'] = 0;
    $_SESSION['message'] = "Game reset! Guess a new number between 1 and 100.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Number Guessing Game</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; text-align: center; }
        .message { padding: 20px; margin: 20px; background: #f0f0f0; border-radius: 5px; }
        input[type="number"] { padding: 10px; font-size: 16px; width: 150px; }
        button { padding: 10px 20px; font-size: 16px; margin: 5px; cursor: pointer; }
        .attempts { color: #666; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>🔢 Number Guessing Game</h1>
    
    <div class="message">
        <?php echo $_SESSION['message']; ?>
    </div>
    
    <?php if (isset($_SESSION['number'])): ?>
        <form method="POST">
            <input type="number" name="guess" min="1" max="100" required autofocus>
            <button type="submit">Guess</button>
            <button type="submit" name="reset">Reset Game</button>
        </form>
        <div class="attempts">
            Attempts: <?php echo $_SESSION['attempts']; ?>
        </div>
    <?php else: ?>
        <form method="POST">
            <button type="submit" name="reset">Play Again</button>
        </form>
    <?php endif; ?>
    
    <p><small>Hint: The number is between 1 and 100</small></p>
</body>
</html>