<?php 
use core\App;
use core\Database;
use core\validator;

$db = App::resolve(Database::class);
$error = [];

   
    if(!Validator::string($_POST['body'],1,255)){
        $error['body'] = "Note must be between 1 and 255 characters";
    }
    
    if(!empty($error)){
        return view('views/notes/create.view.php',['error' => $error]);
    }

    $body = $_POST['body'];
    $current_user = $_SESSION['user']['user_id'];
    $db->query("INSERT INTO notes (body, user_id) VALUES (:body, :user_id)", [
        'body' => $body,
        'user_id' => $current_user
    ]);

header("Location: /notes");
    exit;

