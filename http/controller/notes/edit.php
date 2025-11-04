<?php 
use core\App;
use core\Database;

$db = App::resolve(Database::class);


$note = $db->query("SELECT * FROM notes WHERE id = ?", [$_GET['id']])->findorfail();

$current_user = $_SESSION['user']['user_id'];

authorize($current_user === $note['user_id']);


require base_path("views/notes/edit.view.php");
