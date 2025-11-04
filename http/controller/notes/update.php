<?php 
use core\App;
use core\Database;
use core\validator;

$db = App::resolve(Database::class);

$current_user = $_SESSION['user']['user_id'];

// Find the corresponding note
$note = $db->query("SELECT * FROM notes WHERE id = ?", [$_POST['id']])->findorfail();

// Authorize the user
authorize($current_user === $note['user_id']);

// Validate the input
$error = [];
if(!Validator::string($_POST['body'],1,255)){
    $error['body'] = "Note must be between 1 and 255 characters";
}

if(!empty($error)){
    return view('views/notes/edit.view.php',[
        'error' => $error,
        'note' => $note
    ]);
}

// Update the note in the database
$db->query("UPDATE notes SET body = :body WHERE id = :id", [
    'id' => $_POST['id'],
    'body' => $_POST['body']
]);

// Redirect to the notes page
header("Location: /show?id=" . $_POST['id']);
exit;

?>