<?php 
$errors=[];
if (isset($_POST['submit'])) {

    
    $name=$_POST['name'];
    $email=$_POST['email'];

    if($name==""){
        $errors["name"]="Please file the name filled";
    }else if (!preg_match( "/^[a-zA-Z .]{3,}$/", $name)) {
         $errors["name"]="Invalid name";
    }

    if (empty($email)) {
        $errors["email"]="Please file the email filled";
    } else if(!preg_match("/^[a-zA-Z0-9._]{3,}@[a-zA-Z0-9.-]{3,}\.[a-zA-Z]{2,}$/", $email)){
         $errors["email"]="Invalid email";
    }
    

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
</head>
<body>
    <h1>Form Validation</h1>
    <form action="" method="post">
        <label for="name">Give your name:</label> <br>
        <input type="text" id="name" name="name" ><br>

        <?php 
        
        echo isset($errors["name"])? "<p style='color:red'>
        {$errors['name']}
        </p>" :""
        
        
        ?>

        <label for="email">Give your email:</label> <br>
        <input type="text" id="email" name="email" ><br>
        
           <?php 
        
        echo isset($errors["email"])? "<p style='color:red'>
        {$errors['email']}
        </p>" :""
        
        
        ?>

        <input type="submit" name="submit">
         
    </form>
</body>
</html>