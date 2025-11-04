<?php 
use core\App;



$db = App::resolve('core\Database');

$currentUser = $_SESSION['user']['user_id']; // this should come from session or auth system


    
$note = $db->query("SELECT * FROM notes WHERE id = ?", [$_POST['id']])->findorfail();


authorize($note['user_id'] === $currentUser);


    $db->query("DELETE FROM notes WHERE id = :id", [
        'id' => $_POST['id']
    ]);
    header("Location: /notes");
    exit;
