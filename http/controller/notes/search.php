<?php 
use core\App;
use core\Database;

$db = App::resolve(Database::class);

$search = $_GET['search'];

$notes = $db->query("SELECT * FROM notes WHERE body LIKE :search AND user_id = :user_id",[
    'search' => "%$search%",
    'user_id' => $_SESSION['user']['user_id']
])->findAll();
?>
<div class="searched-list ml-2">
<?php if(!empty($notes)): ?>
<?php foreach ($notes as $note) : ?>
<ul class="list-group">
    <li class="list-group-item">
        <a href="/show?id=<?=$note['id']?>" class="text-info text-decoration-underline">
            <?= $note['id']. ' : ' .htmlspecialchars($note['body']) ?>
        </a>
    </li>
</ul>
    <?php endforeach; ?>
<?php else: ?>
    <p class="ml-2">Not found.</p>
<?php endif; ?>



