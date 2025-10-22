<?php 
use core\Authenticator;
use http\forms\LoginForm;
use core\Session;

  $form = LoginForm::validate($attributes = [
    'email'=>$_POST['email'],
    'password'=>$_POST['password']
  ]);

  $signedIn = (new Authenticator)->attempt($attributes['email'], $attributes['password']);

if(!$signedIn){
         $form->error
         ('password', "No matching account for that email and password"
         )->throw();

}

    redirect("/");



?>