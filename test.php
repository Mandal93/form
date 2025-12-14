<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
</head>
<body>
    <h2>Login Page</h2>
    <form method="post" action="">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>

    <?php
    
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if (isset($_POST['login'])) {
            echo "Login Button Clicked<br>";
        // Step 1: Database connection
        $con = mysqli_connect("localhost", "root", "", "school_db");

        // Step 2: Read input
        $user = $_POST['username'];
        $pass = $_POST['password'];

        // Step 3: Query to check credentials
        $sql = "SELECT * FROM student WHERE username='$user' AND password='$pass'";

        $result = mysqli_query($con, $sql);

        // Step 4: Check result
        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('Login Successful!');</script>";
            header("refresh:1; url=dashboard.php");
        } else {
            echo "<p style='color:red;'>Invalid username/password</p>";
        }

        // Step 5: Close connection
        mysqli_close($con);
    }
}
    ?>
</body>
</html>
