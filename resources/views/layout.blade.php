<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Alumnos</title>
    {{-- Estilos CSS muy básicos para que se vea decente. Más adelante podemos mejorarlo. --}}
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f4f4; }
        .container { max-width: 960px; margin: 20px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        header { background-color: #0056b3; color: #fff; padding: 20px; text-align: center; }
        header h1 { margin: 0; }
        footer { text-align: center; padding: 20px; margin-top: 20px; color: #777; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #0056b3; color: #fff; text-decoration: none; border-radius: 5px; }
        .btn-edit { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
    </style>
</head>
<body>

    <header>
        <h1>Sistema de Administración de Alumnos</h1>
    </header>

    <main class="container">
        {{-- Esta es la directiva MÁS IMPORTANTE. Le dice a Blade:
             "En este lugar vas a insertar el contenido específico de cada página". --}}
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Mi Aplicación. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
