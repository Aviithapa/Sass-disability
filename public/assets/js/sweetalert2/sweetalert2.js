import Swal from 'sweetalert2'

const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  width: 'auto',
  showConfirmButton: false,
  timer: 5000
});

try {
  window.Swal = Swal

  window.Toast = Toast
} catch (e) {}

export { Swal, Toast };
