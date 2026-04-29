<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700|Nunito:400,600" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body>
<header class="d-flex align-items-center justify-content-between p-3" 
        style="background-color: #0A5E7D;"> 
    <!-- Ajusta el color o utiliza una clase de Bootstrap como bg-dark, bg-primary, etc. -->

    <!-- Título con fuente Montserrat -->
    <h1 class="mb-0" style="font-family: 'Montserrat', sans-serif; color: #fff;">
        Manos paceñas
    </h1>

    <!-- Botones con fuente Nunito -->
    <div>
        <button class="btn btn-light me-2" style="font-family: 'Nunito', sans-serif;">
            Iniciar sesión
        </button>
        <button class="btn btn-light" style="font-family: 'Nunito', sans-serif;">
            Cerrar sesión
        </button>
        
        <!-- Ícono de ajustes (usando Bootstrap Icons como ejemplo) -->
        <button class="btn btn-light ms-3" style="font-family: 'Nunito', sans-serif;">
            <i class="bi bi-gear"></i>
        </button>
    </div>
</header>
</body>
</html>