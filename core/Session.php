<?php 

namespace core;

class Session {

  public static function put($key,$value){
         $_SESSION[$key] = $value;
  }

  public static function get($key){
        return $_SESSION['__flash'][$key] ?? $_SESSION[$key] ?? null;
  }

  public static function flash($key,$value){
        $_SESSION['__flash'][$key] = $value;
  }

    public static function has($key){
            return isset($_SESSION[$key]);
    }
 
    public static function unflash(){
        unset($_SESSION['__flashed']);
        unset($_SESSION['form_data']);

    }
   
    public static function flush(){
        $_SESSION = [];
    }

    public static function destroy(){
         static::flush();
          session_destroy();

           // Clear session cookie
           $param = session_get_cookie_params();

           setcookie('PHPSESSID','',time()-3600,$param['path'],$param['domain'],$param['secure'],$param['httponly']);

    }

}


?>