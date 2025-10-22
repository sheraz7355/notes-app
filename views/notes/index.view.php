<?php 
  view("views/partials/header.php");
  view("views/partials/body.php");
?>


<h1 class="mt-2 ml-2 mb-5">My-Notes</h1>

<?php foreach ($notes as $note) : ?>
<ul class="list-group">
    <li class="list-group-item">
        <a href="/show?id=<?=$note['id']?>" class="text-info text-decoration-underline">
            <?= $note['id']. ' : ' .htmlspecialchars($note['body']) ?>
        </a>
    </li>
</ul>


    <?php endforeach; ?>

  
  <div class="mt-3 mb-5 ml-2">
  <a href="/notes/create" class="btn btn-outline-info my-2 my-sm-0 ml-2">
    Add Note
  </a>
</div>




<?php 
  view("views/partials/footer.php");
?>