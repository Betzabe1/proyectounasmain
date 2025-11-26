function add_diseño(){
    window.location.href="Add_Dise.html"
}
function login(){
  window.location.href="login.html"

}
function cerrarPagina() {
  window.location.href ="index.php";
}
function previewImage(event) {
    console.log('heee')

    const file = event.target.files[0];  
    
    // Verificar si se seleccionó un archivo
    if (!file) {
      console.log('No se seleccionó ningún archivo.');
      return;
    }
  
    // Verificar si el archivo es una imagen
    if (!file.type.startsWith('image/')) {
      alert('Por favor selecciona un archivo de imagen.');
      return;
    }
  
    const reader = new FileReader();
  
    reader.onload = function(e) {
      const imagePreview = document.getElementById('image-preview');
      const iconWrapper = document.querySelector('.icon-wrapper');
  
      imagePreview.src = e.target.result;
      imagePreview.style.display = 'block'; 
      iconWrapper.querySelector('i').style.display = 'none';  
    };
  
    reader.onerror = function() {
      console.error('Hubo un error al leer el archivo.');
    }
  
    // Cargar el archivo seleccionado
    reader.readAsDataURL(file);
  }

