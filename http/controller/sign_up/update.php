<?php 
use core\App;
use core\Validator;
use core\Database;
use core\Authenticator;

$db = App::resolve(Database::class);

// first we check the validation 

$email = $_POST['email'];
$password = $_POST['password'];

$error = [];

if(!Validator::email($email)){
    $error['email'] = "Email is invalid";
}

if(!Validator::string($password,4,15)){
    $error['password'] = "password should between 4
     and 15 characters";
}
//noq we check if it has any errors

if(!empty($error)){
    return view("views/sign_up/create.view.php",['error'=>$error,'password'=>$password,'email'=>$email]);
}
//check if email existed before

$user = $db->query("SELECT * FROM users where email = :email",['email'=>$email])->find();

// if returns true means user already existed and if false we should registernew one 
if($user){
    $error['email'] = "Email already exists";
    return view("views/sign_up/create.view.php",['error'=>$error,'password'=>$password,'email'=>$email]);
    exit();
}else{
//now everything checked lets update the query 

$db->query("INSERT INTO users(password,email) VALUES (:password,:email)",
[':password'=>password_hash($password,PASSWORD_BCRYPT),':email'=>$email]);



(new Authenticator)->login($user);

header('location: /');
exit();
}
?>