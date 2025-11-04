<?php 


namespace core\middleware;
class Guest {

    public function handle(){
        if(isset($_SESSION['user']) &&
            !empty($_SESSION['user']['email']) &&
            !empty($_SESSION['user']['user_id'])){
            header('location: /403');
            exit();
        }
    }
}

?>