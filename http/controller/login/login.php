<?php 

use core\Session;

 view("views/login/login.view.php",['error'=>Session::get('errors') ?? null,'email'=>old('email') ?? '']);



?>