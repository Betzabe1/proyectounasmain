document.getElementById('agendarCita').addEventListener('click', () => {
    const form = document.getElementById('formCita');
    const formData = new FormData(form);
  
    fetch('./acciones/agendarCita.php', {
      method: 'POST',
      body: formData,
    })
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          Swal.fire({
            title: 'Cita agendada',
            text: 'Tu cita ha sido registrada exitosamente.',
            icon: 'success',
          }).then(() => {
            location.reload(); // Recarga la página.
          });
        } else if (data.status === 'conflict') {
          Swal.fire({
            title: 'Horario no disponible',
            text: 'Ya existe una cita registrada en esta fecha y hora.',
            icon: 'warning',
          });
        } else {
          Swal.fire({
            title: 'Error',
            text: 'Ocurrió un error al registrar la cita.',
            icon: 'error',
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        Swal.fire({
          title: 'Error',
          text: 'Ocurrió un error inesperado.',
          icon: 'error',
        });
      });
  });
  