<?php
$name_error = '';
$name = ''; // Initialize $name
if($_SERVER['REQUEST_METHOD'] == "GET"){
    //echo'GET';

    if(isset($_GET['signup'])){ // Fixed typo here
       // echo"signup button submitted";
       $name = $_GET['name'];
        $password = $_GET['password'];
       echo strlen($name);
    //    $name = trim($name);
      //$strlen = strlen($name);
       //echo $strlen;
      
    }
    $strlen = strlen($name);
    if(!$strlen) {
        echo "Name is empty, it is required";
        $name_error = "<span style='color:red'>Name is required</span>";
    }else{
        echo"<br> The name is: " . $name;
    }
}
?>
<h2>Sign up Form</h2>
<form action="">
    Name:<input type="text" name="name"> 
    <?php echo $name_error;?>
    <br>
    password: <input type="password" name="password"><br>
    
    
    <input type="reset" value="Clear">
    <input type="submit" name="signup" value="Sign Up"> <!-- Fixed typo here -->
</form>