<?php
$err = [];
$users=[
    'admin'=>'admin123',
    'yojana'=>'yoju123',
    'guest'=>'guest123'
];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

if (isset($_POST['username']) && !empty($_POST['username']) &&
trim($_POST['username'])) {
$username = $_POST['username'];
}else{
$err['username']= "enter username";
}
if (isset($_POST['Password']) && !empty($_POST['Password'])){
$Password = $_POST['Password'];
}else{
$err['Password']= "enter password";
}
if(count($err)==0){

    if(isset($users[$username])&&$users[$username]==$Password)
    {
        echo'Login Sucessfully';
    }else{
        echo'Login failed';
    }
    
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h1> Form Login</h1>
   <form action="" method="post">
<label for="username">Username</label>
<input type="text" name="username" placeholder="Enter username"
value="<?php echo isset($username)?$username:'' ?>" />
<?php echo isset($err['username'])?$err['username']:'' ?>
<br />
<label for="Password">Password</label>
<input type="text" name="Password" placeholder="Enter password"
value="<?php echo isset($Password)?$Password:'' ?>" />
<?php echo isset($err['Password'])?$err['Password']:'' ?>
<br />
<input type="submit" name="btnSumbit" value="Login"/>
</form>
</body>
</html>