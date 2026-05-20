<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 70vh;
            gap: 40px;
        }

        .card {
            background: white;
            padding: 30px;
            width: 250px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
        }

        .login {
            background: #3498db;
        }

        .register{
            background: #2ecc71;
        }

        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>Bienvenido a la Tienda</h1>
</header>

<div class="container">

    <div class="card">
        <h2>Iniciar Sesión</h2>
        <p>Accede con tu cuenta</p>
        <a href="/login" class="login">Login</a>
    </div>

    <div class="card">
        <h2>Registrarse</h2>
        <p>Crea una nueva cuenta</p>
        <a href="/register" class="register">Registro</a>
    </div>

</div>

<footer>
    <p>© {{ date('Y') }} Mi Tienda - Todos los derechos reservados</p>
</footer>

</body>
</html>