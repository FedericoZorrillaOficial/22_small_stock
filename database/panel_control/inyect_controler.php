<?php

 
  
  //activar seción
  session_start();
  
  
  
  
  //cargar datos de formulario
  $try_goIn = json_decode($login_info, true);
  
  
  
  
  
  
  function logOut($login){
   
    session_unset();
    session_destroy();
    
    return $login;
   
  }
  
  
  
  
  
  
  function cargar_panel($panel, $try_login){
   
    
    //cargar macros
    $login_expired = file_get_contents(__DIR__ . '/macros/login_expired.html');
    
    $login = file_get_contents(__DIR__ . '/macros/login_wrong.html');
    
    $inicio = file_get_contents(__DIR__ . '/macros/panel_inicio.html');
    
    $inventario = file_get_contents(__DIR__ . '/macros/panel_inventario.html');
    
    $soporte = file_get_contents(__DIR__ . '/macros/panel_soporte.html');
  
    
    
    switch ($panel) {
     
      
      case 0:
        return logOut($login_expired);
      break;
      
      case 1:
        return $inicio;
      break;
      
      case 2:
        return $soporte;
      break;
      
      case 3:
        return $inventario;
      break;
      
      
      default:
        return logOut($login);
      
    }
    
    
   
  }
  
  
  
  
  
  
  
  function login($try_login){
   
    
    //borrar secion
    $_SESSION = [];
    
    
    
    
    //guardar token
    $_SESSION['secion_token'] = $try_login[3];
    
    //guardar ip
    $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
    
    
    
    //cargando html
    $login_macro = file_get_contents(__DIR__ . '/macros/login_wrong.html');
    
    
    
    //cargar datos de usuario
    $user = json_decode(file_get_contents(__DIR__ . '/user/userData.json'), true);
    
    
    
    //validando login
    if($user[0] === $try_login[0] && $user[1] === $try_login[1]){
      
      $_SESSION['login'] = true;
      return cargar_panel(1, $try_login);
      
    }else{
      
      $_SESSION['login'] = false;
      return $login_macro;
      
    }
    
   
  }
  
  
  
  
  
  
  
  function supervisor($try_login){
   
    
    $_SESSION['timeOut'] = time();
    
    
    if($_SESSION['login'] ?? false && $_SESSION['login'] === true){
      
      if($_SESSION['ip'] === $_SERVER['REMOTE_ADDR'] && $_SESSION['secion_token'] === $try_login[3]){
        
        return cargar_panel($try_login[2], $try_login);
        
      }else{
        
        return cargar_panel(0, $try_login);
        
      }
      
     
    }else{
     
      
      return cargar_panel(0, $try_login);
      
     
    }
    
   
  }
  
  
  
  
  
  
  
  
  function control($estado){
   
    
    switch ($estado[2]) {
     
      case 0:
        return login($estado);
      break;
      
      case 1:
      case 2:
      case 3:
        return supervisor($estado);
      break;
      
      case 4:
        return cargar_panel(0, $estado);
      break;
      
      
      default:
        return login($estado);
      
    }
    
   
  }
  
  
  
  
  //establecer time out
  if(isset($_SESSION['timeOut'])){
    
    if (time() - $_SESSION['timeOut'] > 1200) {
      
      $_SESSION['timeOut'] = time();
      return cargar_panel(0, $try_goIn);
      
    }
    
  }else{
    
    $_SESSION['timeOut'] = time();
    
  }
  
  
  
  
  
  //enviando respuesta
  return control($try_goIn);
  
  
  
  
  /*
  //cargar datos de usuario
  $user = json_decode(file_get_contents(__DIR__ . '/user/userData.json'), true);
  
  
  
  //cargar datos de formulario
  $try_login = json_decode($login_info, true);
  
  
  
  //guardar token
  session_start();
  $_SESSION['secion_token'] = $try_login[3];
  
  
  
  //guardar ip
  $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
  
  
  
  //guardando estado de login
  if($try_login[2] === 0){
    
    if($user[0] === $try_login[0] && $user[1] === $try_login[1]){
      
      $_SESSION['login'] = true;
      
    }else{
      
      $_SESSION['login'] = false;
      
    }
    
  }
  
  
  
  
  //cargar macros
  $login = file_get_contents(__DIR__ . '/macros/login.html');
  
  $inicio = file_get_contents(__DIR__ . '/macros/panel_inicio.html');
  
  
  
  
  //enviando respuesta
  if($_SESSION['login'] == true){
    return $inicio;
  }else{
    return $login;
  }
  
  */
 

?>