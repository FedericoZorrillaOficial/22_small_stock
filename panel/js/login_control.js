
 
  
  const token = document.querySelector('meta[name="page-token"]').content;
  
  
  
  
  
  function botonesAccion(data, element){
   
    switch(data){
      
      case "1":
      case "2":
      case "3":
        const panel = parseInt(data);
        change_panel(panel);
      break;
      
      case "logOut":
        logOut();
      break;
      
      default:
        logOut();
      
    }
   
  }
  
  
  
  
  
  
  function activar_botones() {
    
    const botones = document.querySelectorAll("button");
    
    
    
    botones.forEach(btn => {
      
      const accion = btn.classList[0];
      
      btn.addEventListener("click", () => {
        
        botonesAccion(accion, btn);
        
      });
      
    });
    
  }
  
  
  
  
  
  
  function publicar(html_info){
    
    document.querySelector("body").innerHTML = html_info;
    
    activar_login();
    activar_botones();
    changer();
    
  }
  
  
  
  
  
  
  function consultar(datos){
   
    
    return fetch('php/pasador.php', {
      
      method: 'POST',
      headers: {'Content-Type': 'text/plain'},
      body: JSON.stringify(datos)
      
    })
    
    .then(response => response.text())
    .then(resp => {
      
      return resp;
      
    })
    .catch(error => {
      
      console.log('Error: ', error);
      
    });
    
   
  }
  
  
  
  
  
  
  
  async function change_panel(panel){
   
    
    const respuesta = await consultar([null, null, panel, token]);
    
    publicar(respuesta);
    
   
  }
  
  
  
  
  
  
  async function logOut(){
   
    const respuesta = await consultar([null, null, 4, token]);
    
    publicar(respuesta);
    
   
  }
  
  
  
  
  
  
  
  function activar_login(){
   
    
    if(document.getElementById("login")){
      
      const form = document.getElementById("login");
      
      
      form.addEventListener("submit", async function(e) {
       
        
        e.preventDefault();
        
        const formData = new FormData(form);
        
        const datos = Object.fromEntries(formData);
        
        
        const respuesta = await consultar([datos.username, datos.password, 0, token]);
        
        publicar(respuesta);
        
       
      });
      
    }
    
   
  }
  
  
  
  
  //cargar login
  window.addEventListener("load", async function(){
   
    
    activar_login();
    
  }, false);
  
 

