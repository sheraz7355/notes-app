<?php 
use core\App;
use core\Database;

auth_user();
$db = App::resolve(Database::class);
$email = $_SESSION['user']['email'] ?? 'guest';

$user = $db->query("SELECT user_id FROM users where user_id = :user_id",['user_id' => $_SESSION['user']['user_id']])->find();

if(!$user){
    redirect('/login');
}else{
$notes = $db->query("SELECT * FROM notes where user_id = :user_id",['user_id' => $user['user_id']])->findAll();


   view("views/notes/index.view.php", ['notes' => $notes]);  
}
?>  