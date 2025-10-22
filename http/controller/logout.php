<?php

use core\Authenticator;

(new Authenticator)->logout();
// Redirect to home page
header('Location: /');
exit;

?>