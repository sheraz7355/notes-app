<?php 
use core\App;
use core\Database;


$db = App::resolve(Database::class);
$notes = $db->query("SELECT * FROM notes where user_id = 2")->findAll();

  require base_path("views/notes/index.view.php");
?>  