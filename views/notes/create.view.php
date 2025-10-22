<?php 
  view("views/partials/header.php");
  view("views/partials/body.php");
?>



<div class="mt-4 ml-5 mb-3">

    <label for = "notes-body" class = "form-label text-info h4">Create a new note</label>
    <form method="POST">
        <div class="mb-3 mr-5">
            <textarea class="form-control " id="notes-body " name="body" rows="3" ><?= $_POST['body'] ?? '' ?></textarea>
        </div>
        <div class="alert-message">
          <?php if(isset($error['body'])): ?>
            <p class="text-danger"><?= $error['body'] ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-info">Create Note</button>
    </form>
        

</div>




<?php 
  view("views/partials/footer.php");
?>