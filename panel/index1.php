<?php

 
  
  $token = bin2hex(random_bytes(32));
$_SESSION['page_token'] = $token;
  
 

?>

<!DOCTYPE html>
<html lang="es">
  <head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="page-token" content="<?= htmlspecialchars($token) ?>">
    
    
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self'; object-src 'none'; base-uri 'none';">
    
    
    <link id="estilo" rel="stylesheet" href="styles/login.css">
    
    
    
    <title>
      Formulario de Login
    </title>
    
    
  </head>
  <body>
   
    
    <form method="post" id="login">
      
      <h1>
        <span>I</span>niciar Sesión 48
      </h1>
      
      <input type="text" name="username" id="username" placeholder="Usuario" required>
      
      <input type="password" name="password" id="password" placeholder="Contraseña" required>
      
      <input type="submit" value="Entrar" class="button"></input>
      
    </form>
    
    
    
    
  </body>
  
  <script src="js/control/login.js"></script>
  
  <script src="js/control/inicio.js"></script>
  
  <script src="js/control/soporte.js"></script>
  
  <script src="js/control/inventario.js"></script>
  
  
  <script src="js/changer.js"></script>
  
  <script src="js/login_control.js"></script>
  
</html>
