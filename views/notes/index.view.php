<?php 
view("views/partials/header.php");
view("views/partials/body.php");
?>

<div id="results" class="list-group mt-2"></div>

<h1 class="mt-2 ml-2 mb-5">My Notes</h1>

<div id="notes-list" class="notes-list ml-2">
  <?php if (!empty($notes)): ?>
    <?php foreach ($notes as $note): ?>
      <ul class="list-group">
        <li class="list-group-item">
          <a href="/show?id=<?= $note['id'] ?>" class="text-info text-decoration-underline">
            <?= $note['id'] . ' : ' . htmlspecialchars($note['body']) ?>
          </a>
        </li>
      </ul>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="ml-2">You have no notes yet.</p>
  <?php endif; ?>
</div>

<div class="mt-3 mb-5 ml-2">
  <a href="/notes/create" class="btn btn-outline-info my-2 my-sm-0 ml-2">Add Note</a>
</div>

<!-- ✅ Include jQuery properly -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
\
<script>
$(document).ready(function() {
  $("#search-notes").on("keyup", function() {
    let value = $.trim($(this).val());

   $.ajax({
      url: '/notes/search',
      type: 'GET',
      data: { search: value },
      success: function(data) {
        $("#notes-list").html(data);
      },
      error: function() {
        console.error('Error fetching search results.');
      }
    });
  
  });
});
</script>

<?php 
view("views/partials/footer.php");
?>
