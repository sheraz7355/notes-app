<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">  
<title>Notes-app</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-info">
  <a class="navbar-brand" href="/">Notes App</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item  <?= urlis('/') ? 'active' : '' ?>">
        <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
      </li>
      <?php if(isset($_SESSION['user']) && !empty($_SESSION['user']['email'])) : ?>
      <li class="nav-item <?= urlis('/notes') ? 'active' : '' ?>">
        <a class="nav-link" href="/notes">Notes</a>
      </li>
       <?php endif; ?>

      
      <li class="nav-item <?= urlis('/about') ? 'active' : '' ?>">
        <a class="nav-link" href="/about">About</a>
      </li>
     
    </ul>
    <?php if((urlis('/notes')) ?? false): ?>
    <div class="form-inline my-2 my-lg-0 custom-search-form" style="position: relative;">
  <input class="form-control mr-sm-2" id="search" type="text" placeholder="Search notes..." aria-label="Search" autocomplete="off">
  <div id="searchDropdown" class="dropdown-menu" 
       style="display:none; position:absolute; top:100%; left:0; max-height:300px; overflow-y:auto;"></div>
</div>

</div>


    <?php endif; ?>
    <?php if(isset($_SESSION['user']) && !empty($_SESSION['user']['email']) ): ?>
          <a href="/logout" class="btn btn-outline-dark text-white ml-1">Logout</a>
      <?php else:?> 
          <a href="/login" class="btn btn-outline-dark text-white ml-1">Login</a>
      <a href="/sign_up" class="btn btn-outline-dark text-white ml-1">Sign Up!</a>
      <?php endif; ?>
  </div>
  </nav>