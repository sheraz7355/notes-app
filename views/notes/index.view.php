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
<script>
$(document).ready(function() {
  const dropdown = $("#searchDropdown");
  const searchInput = $("#search");

  $("#search").on("keyup focus", function() {
    const value = $.trim($(this).val());
    if (value === "") {
      dropdown.hide().removeClass("show wide");
      return;
    }

    $.ajax({
      url: '/notes/search',
      type: 'GET',
      data: { search: value },
      success: function(data) {
        dropdown.html(data).show().addClass("show");

        // Auto width adjustment
        const longestItem = dropdown[0].scrollWidth;
        const inputWidth = searchInput.outerWidth();

        if (longestItem > inputWidth * 1.2) {
          dropdown.addClass("wide");
        } else {
          dropdown.removeClass("wide");
        }
      },
      error: function() {
        dropdown.hide().removeClass("show wide");
      }
    });
  });

  // Hide when clicking outside
  $(document).on("click", function(e) {
    if (!$(e.target).closest(".custom-search-form").length) {
      dropdown.hide().removeClass("show wide");
    }
  });
});

</script>

<style>
  /* Base dropdown styling */
#searchDropdown {
  min-width: 100%;
  white-space: nowrap;          /* prevent wrapping */
  background-color: #fff;
  border: 1px solid #dee2e6;
  border-radius: 0 0 .25rem .25rem;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  z-index: 1050;
  transition: all 0.15s ease;
}

/* Each dropdown item */
#searchDropdown a.dropdown-item {
  padding: .5rem 1rem;
  font-size: 0.95rem;
  color: #212529;
  display: block;
  text-overflow: ellipsis;
  overflow: hidden;
}

/* Hover effect */
#searchDropdown a.dropdown-item:hover {
  background-color: #e3f2fd;
}

/* Responsive auto-expanding behavior */
@media (min-width: 768px) {
  #searchDropdown.wide {
    min-width: 200%;
    left: -50%; /* expand equally on both sides */
  }
}
@media (min-width: 992px) {
  #searchDropdown.wide {
    min-width: 300%;
    left: -100%; /* expand equally on both sides */
  }
}
</style>

<?php 
view("views/partials/footer.php");
?>
