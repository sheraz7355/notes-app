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

//now check if email existed in reality

$url = 'http://apilayer.net/api/check';
$params = http_build_query([
    'access_key' => '67e188a473fea736069f3a320d8339fa',
    'email' => $email,
    'smtp' => 1,
    'format' =>  1
]);

$ch = curl_init($url . '?' . $params);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
if ($response) {
    $result = json_decode($response, true);

    // 🧠 Debug: uncomment this if needed to see API output
    // var_dump($result); exit;

    // ✅ Check if API returned an error message
    if (!isset($result['format_valid']) || !isset($result['smtp_check'])) {
    $error['email'] = "Email verification failed (incomplete response).";
    return view("views/sign_up/create.view.php", [
        'error' => $error,
        'password' => $password,
        'email' => $email
    ]);
}

// Check if email is invalid
if (!$result['format_valid'] || !$result['smtp_check']) {
    $error['email'] = "Email is not valid or does not exist.";
    return view("views/sign_up/create.view.php", [
        'error' => $error,
        'password' => $password,
        'email' => $email
    ]);
}


} else {
    $error['email'] = "Unable to verify email at this time.";
    return view("views/sign_up/create.view.php", [
        'error' => $error,
        'password' => $password,
        'email' => $email
    ]);
}


if($user){
    $error['email'] = "Email already exists";
    return view("views/sign_up/create.view.php",['error'=>$error,'password'=>$password,'email'=>$email]);
    exit();
}else{
//now everything checked lets update the query 

$db->query("INSERT INTO users(password,email) VALUES (:password,:email)",
[':password'=>password_hash($password,PASSWORD_BCRYPT),':email'=>$email]);

$user = $db->query("SELECT * FROM users where email = :email",['email'=>$email])->find();


(new Authenticator)->login($user);

header('location: /');
exit();
}

?>