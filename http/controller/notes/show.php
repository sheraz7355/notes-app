<?php 
use core\App;
use core\Database;

$db = App::resolve(Database::class);


$currentUser = 2; // this should come from session or auth system


 

$note = $db->query("SELECT * FROM notes WHERE id = ?", [$_GET['id']])->findOrFail();

  

authorize($note['user_id'] === $currentUser);

  require base_path("views/notes/show.view.php");

?>


