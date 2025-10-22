<?php 
  view("views/partials/header.php");
  view("views/partials/body.php");
?>



<div class="mt-4 ml-5 mb-3">

    <label for = "notes-body" class = "form-label text-info h4">Edit Note</label>
    <form method="POST" action="/notes/update">
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $note['id'] ?>">
        <div class="mb-3 mr-5">
            <textarea class="form-control " id="notes-body " name="body" rows="3" ><?= htmlspecialchars($_POST['body'] ?? $note['body'] ?? '') ?></textarea>
        </div>
        <div class="alert-message">
          <?php if(isset($error['body'])): ?>
            <p class="text-danger"><?= $error['body'] ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-info">Update Note</button>
          <a href="/show?id=<?=$note['id']?>" class = "btn btn-danger">
            <input type="hidden" name = "__method" value="GET">  
         Cancel
    </a>
    </form>
        
   

</div>




<?php 
  view("views/partials/footer.php");
?>