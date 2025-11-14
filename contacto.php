<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacto</title>
  <meta name="description" content="">
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <link rel="stylesheet" href="styless.css">
</head>
<body>
  <?php 
  include "encabezado.php";?>
  <?php 
  include "menu.php";?>
  <div class="anch margen centrar">
    <div class="ancho margen centrar parteverde3">
    <div>
      <h2 class="letrasblancas">Request Now</h2>
    </div>
  </div>
  <br><br><br>
  <div class=" ancho margen centrar parteblanca3">
    <h3 class="verde2">Beautifully designed, print-ready massage gift certificate</h3>
    <br>
    <p class="ancho margen centrar texto9">Leave your personal data, phone, select the desirable service and suitable time. Leave a request and check the email</p>
  </div>
  <div class="ancho margen centrar cuadroverde">
    <form action="" class="fondo">
      <input id="email" type="text" placeholder="Enter your email:">
      <input id="telefono" type="text" placeholder="Enter your phone:">
      <input id="servicio" type="text" placeholder="Select services:">
      <input id="time" type="text" placeholder="Select time:">
      <button type="submit">Leave a Request</button>
    </form>
  </div>
  <script>
    $(document).ready(function() {
    $("#validarBtn").click(function(event) {
        
        // Para obtener los valores de los 4 campos
        const email = $("#email").val().trim();
        const telefono = $("#telefono").val().trim();
        const servicio = $("#servicio").val().trim();
        const time = $("#time").val().trim();

        // 1. Validar Email
        if (email === "") {
            event.preventDefault(); 
            alert("Ingresa una dirección de correo electrónico.");
            $("#email").focus();
            return false;
        }

        // 2. Validar Teléfono
        if (telefono === "") {
            event.preventDefault(); 
            alert("Ingresa un número de teléfono.");
            $("#telefono").focus();
            return false;
        }

        // 3. Validar Servicio (Select)
        // Validación de select: si el valor es "", es que la opción 'placeholder' fue seleccionada.
        if (servicio === "") {
            event.preventDefault(); 
            alert("Debes seleccionar un servicio.");
            $("#servicio").focus();
            return false;
        }

        // 4. Validar Hora (Select)
        if (time === "") {
            event.preventDefault(); 
            alert("Debes seleccionar una hora.");
            $("#time").focus();
            return false;
        }
        
        // Si se llega aquí, pues todos los campos son válidos y el formulario se envía.
      });
    });
  </script>
  <?php 
  include "footer.php";?>
</body>
</html>