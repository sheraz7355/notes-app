<?php 

require base_path("views/partials/header.php");
require base_path("views/partials/body.php")

?>

<!-- login form -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card shadow-sm border-info" style="width: 100%; max-width: 400px;">
    <div class="card-body">
      <h4 class="card-title text-center text-info mb-4">Sign Up</h4>
      <form action="/sign_up/update" method="POST">
        <div class="form-group">
          <label for="email" class="text-info">Email address</label>
          <input type="email" class="form-control border-info" id="email" name="email" placeholder="Enter email" required value = <?= $email ?? ''?> >
        </div>
        <div class="alert-message">
           <?php if(isset($error['email'])):?>
                <p class="text-danger"><?=$error['email']?></p>
            <?php endif;?>
        </div>
        <div class="form-group">
          <label for="password" class="text-info">Password</label>
          <input type="password" class="form-control border-info" id="password" name="password" placeholder="Enter password" required value = <?= $password ?? ''?>>
        </div>
        <div class="alert-message">
           <?php if(isset($error['password'])):?>
                <p class="text-danger"><?=$error['password']?></p>
            <?php endif;?>
        </div>
        <button type="submit" class="btn btn-info btn-block text-white">Sign Up</button>
      </form>
    </div>
  </div>
</div>



<?php 
require base_path("views/partials/footer.php") 
?>