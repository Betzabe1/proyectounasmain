const btnSignIn = document.getElementById("sign-in"),
  btnSignUp = document.getElementById("sign-up"),
  containerFormRegister = document.querySelector(".register"),
  containerFormLogin = document.querySelector(".login");

btnSignIn.addEventListener("click", (e) => {
  containerFormRegister.classList.add("hide");
  containerFormLogin.classList.remove("hide");
});

btnSignUp.addEventListener("click", (e) => {
  containerFormLogin.classList.add("hide");
  containerFormRegister.classList.remove("hide");
});

const vercontrasena = document.getElementById("ver");

vercontrasena.addEventListener('change',()=>{
    if(vercontrasena.checked){
        document.getElementById("contrasena1").type = 'text';
        document.getElementById("contrasena2").type = 'text';
    }else{
        document.getElementById("contrasena1").type = 'password';
        document.getElementById("contrasena2").type = 'password';
    }
})

document.getElementById("btnIniciar").addEventListener("click", () => {
  const formData = new FormData(document.getElementById("formularioInicio"));

  fetch("./acciones/login.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.text())
    .then((data) => {
      console.log("Respuesta del servidor:", data); // Depuración
      switch (data) {
        case "sessionI":
          Swal.fire({
            title: "Bienvenid@",
            text: "Te damos la bienvenida a nuestra web, descubre nuestros productos.",
            icon: "success",
          }).then((result) => {
            
            if (result.isConfirmed) {
              window.location.href = './index.php';
            }
          });
          break;
        case "vacios":
          Swal.fire({
            title: "ERROR",
            text: "Alguno de los campos está vacío, por favor completalos todos.",
            icon: "warning",
          });
          break;
        case "errorI":
          Swal.fire({
            title: "ERROR",
            text: "Contraseña incorrecta.",
            icon: "warning",
          });
          break;
          case "errorC":
            Swal.fire({
              title: "ERROR",
              text: "Correo incorrecto.",
              icon: "warning",
            });
            break;
       
          case "error":
          Swal.fire({
            title: "ERROR",
            text: "Algo no salió bien, intenta de nuevo.",
            icon: "error",
          });
          break;
      }
    })
    .catch((error) => {
      console.log("Error", error);
      alert("Ocurrió un error inesperado");
    });
});
