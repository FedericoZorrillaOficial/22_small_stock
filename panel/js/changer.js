
 
  
  function changer(){
   
    
    const id = document.getElementsByTagName("body")[0].firstElementChild.id;
    
    const estilo = document.getElementById("estilo");
    
    const JS_control = document.getElementById("jscontrol");
    
    
    
    switch(id){
      
      case "login":
        estilo.href="styles/login.css";
        JSlogin_active();
      break;
      
      case "inicio":
        estilo.href="styles/inicio.css";
        JSinicio_active();
      break;
      
      case "inventario":
        estilo.href="styles/inventario.css";
        JSinventario_active();
      break;
      
      case "soporte":
        estilo.href="styles/soporte.css";
        JSsoporte_active();
      break;
      
      default:
        alert("error: id no registrado");
      
    }
    
   
  }
  
 

