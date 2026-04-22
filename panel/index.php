<?php

 
  
  function enviar_2fa($codigo){
   
    
    $token  = '8062119327:AAEG1b53U6HLadgZcZ05oARlV6R0WeER9Os';
    
    $chatId = '5742422499';
    
    
    
    $mensaje  = "<b>Codigo de cesion: </b> " . "<code>$codigo</code>";
    
    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    
    
    $data = http_build_query([
      'chat_id'    => $chatId,
      'text'       => $mensaje,
      'parse_mode' => 'HTML'
    ]);
    
    
    $context = stream_context_create([
      'http' => [
      'method'  => 'POST',
      'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
      'content' => $data,
      'timeout' => 5,
      'ignore_errors' => true
      ]
    ]);
    
    
    $raw = file_get_contents($url, false, $context);
    
    
    $response = json_decode($raw ?? '', true);
    
    return isset($response['ok']) && $response['ok'] === true;
    
  }
  
  
  function init_2fa(){
   
    
    session_start();
    
    
    $codigo = random_int(1000, 9999);
    
    $_SESSION["pin_2fa"] = $codigo;
    
    
    if(enviar_2fa($codigo)){
      
      return "true";
      
    }else{
      
      return "false";
      
    }
    
  }
  
  
  init_2fa();
  
  echo $_SESSION["pin_2fa"];
  
 

?>