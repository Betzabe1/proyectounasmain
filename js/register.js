document.getElementById("btnRegistro").addEventListener("click", () => {
  const formData = new FormData(document.getElementById("formularioRegistro"));

  fetch("./acciones/register.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.text())
    .then((data) => {
      switch (data) {
        case "vacios":
          Swal.fire({
            title: "ERROR",
            text: "Alguno de los campos está vacío, por favor completalos todos.",
            icon: "warning",
          });
          break;
        case "errorP":
          Swal.fire({
            title: "ERROR",
            text: "Las contraseñas que ingresaste no coinciden, por favor revisalas.",
            icon: "warning",
          });
          break;
        case "errorL":
          Swal.fire({
            title: "ERROR",
            text: "La contraseña es de mínimo 6 caracteres, intenta de nuevo.",
            icon: "warning",
          });
          break;
          case "success":
          Swal.fire({
            title: "REGISTRO EXITOSO",
            text: "Tus datos fueron registrados exitosamente. Ahora puedes iniciar sesión.",
            icon: "success",
          }).then((result) => {
            
            if (result.isConfirmed) {
              location.reload();
            }
          });
          break;
          case "error":
          Swal.fire({
            title: "ERROR",
            text: "Algo no salió bien, intenta de nuevo.",
            icon: "error",
          });
          break;
          case "errorCorreoE":
            Swal.fire({
              title: "ERROR",
              text: "El correo que ingresaste ya esta registrado, vuelve a intentar con otro correo.",
              icon: "warning",
            });
            break;
      }
    })
    .catch((error) => {
      console.log("Error", error);
      alert("Ocurrió un error inesperado");
    });
});


