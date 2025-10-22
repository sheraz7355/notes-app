<?php 
  view("views/partials/header.php");
  view("views/partials/body.php");
?>

<h1 class="mt-2 mb-5 text-center">Note</h1>

<div class="container">
  <div class="row justify-content-center">
      <div class="card text-white bg-info mb-3">
        <div class="card-header">Note #<?= (int)$note['id'] ?></div>
        <div class="card-body">
          <h5 class="card-title">Free notes</h5>
          <p class="card-text"><?= htmlspecialchars($note['body']) ?></p>
        </div>
      </div>
    
  </div>
  <div class="row justify-content-center mb-3">
    <form method="POST">
      <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="id" value="<?= (int)$note['id'] ?>">
    <button type="submit" class="btn btn-danger ">Delete Note</button>
  </form>

  </div>
  <div class="row justify-content-center">
  <form action="/notes/edit" method="GET">
    <input type="hidden" name="id" value="<?= (int)$note['id'] ?>">
    <button type="submit" class="btn btn-info ">Edit</button>
  </form>
</div>
  </div>
  






<?php 
  view("views/partials/footer.php");
?>