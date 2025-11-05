<?php

use core\App;
use core\Database;


$db = App::resolve(Database::class);
$user_id = $_SESSION['user']['user_id'] ?? null;
$search = trim($_GET['search'] ?? '');

if (!$user_id || $search === '') exit;

$notes = $db->query(
    "SELECT id, body FROM notes 
     WHERE user_id = :uid AND body LIKE :search 
     ORDER BY id DESC LIMIT 8",
    [
        'uid' => $user_id,
        'search' => "%$search%"
    ]
)->findAll();


if ($notes) {
    foreach ($notes as $note) {
        echo "
        <a href='/notes/show?id={$note['id']}' class='dropdown-item text-info text-decoration-underline'>
           ". $note['id'] . " :
            " . htmlspecialchars(substr($note['body'], 0, 80)) . "
        </a>
        ";
    }
} else {
    echo "<div class='dropdown-item text-muted'>No results found</div>";
}
