<?php

 
  
  //resive los datos
  $login_info = file_get_contents('php://input');
  
  
  //consulta base de datos
  $consulta = dirname(__DIR__, 2) . '/database/panel_control/inyect_controler.php';
  
  
  //captura la respuesta
  $respuesta = include $consulta;
  
  
  //envia la respuesta
  echo $respuesta;
  
 

?>