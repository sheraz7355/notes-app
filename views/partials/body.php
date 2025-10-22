  <a class="navbar-brand" href="/">Notes App</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item  <?= urlis('/') ? 'active' : '' ?>">
        <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
      </li>
      <?php if($_SESSION['user'] ?? false) : ?>
      <li class="nav-item <?= urlis('/notes') ? 'active' : '' ?>">
        <a class="nav-link" href="/notes">Notes</a>
      </li>
       <?php endif; ?>

      
      <li class="nav-item <?= urlis('/about') ? 'active' : '' ?>">
        <a class="nav-link" href="/about">About</a>
      </li>
     
    </ul>
    <?php if((urlis('/notes')) ?? false): ?>
    <form class="form-inline my-2 my-lg-0 custom-search-form" action = "search">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-dark my-2 my-sm-0 " type="submit">Search</button>
    </form> 
    <?php endif; ?>
    <?php if($_SESSION['user'] ?? false): ?>
          <a href="/logout" class="btn btn-outline-dark text-white ml-1">Logout</a>
      <?php else:?>
          <a href="/login" class="btn btn-outline-dark text-white ml-1">Login</a>
      <a href="/sign_up" class="btn btn-outline-dark text-white ml-1">Sign Up!</a>
      <?php endif; ?>
  </div>
  </nav>
  <div class="content">
