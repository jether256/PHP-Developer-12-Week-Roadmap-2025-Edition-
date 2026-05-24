<?php

// Create a simple login form that checks:
// Username: "admin" and Password: "1234"
// Show success or error message
// Your code here...


$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === "admin" && $password === "1234") {
        $message = "<span style='color:green'>Login successful!</span>";
    } else {
        $message = "<span style='color:red'>Invalid credentials!</span>";
    }
}
?>
<form method="POST">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" value="Login">
</form>
<?php echo $message; ?>