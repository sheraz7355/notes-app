<?php 
  view("views/partials/header.php");
  view("views/partials/body.php");
?>

<?= "<h1>About " . ($_SESSION['user']['email'] ?? '') . "</h1>" ?>




<?php 
  view("views/partials/footer.php");
?>