<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geometry Dash - Menú Principal</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle, #1e1e2f, #0d0d13);
            font-family: 'Arial', sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            overflow: hidden;
        }
        h1 {
            font-size: 48px;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-shadow: 0 0 20px #00ffcc, 3px 3px #000;
            margin-bottom: 50px;
            animation: flotar 3s ease-in-out infinite;
        }
        .menu-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .btn-menu {
            width: 250px;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
            color: white;
            background: linear-gradient(45deg, #00ffcc, #0077ff);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            text-shadow: 1px 1px 2px #000;
            box-shadow: 0 5px 15px rgba(0, 255, 204, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-menu:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 25px rgba(0, 255, 204, 0.6);
        }
        @keyframes flotar {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>

    <h1>GEOMETRY DASH</h1>

    <div class="menu-container">
        <!-- Redirige a la selección de niveles -->
        <a href="niveles.php" class="btn-menu">JUGAR</a>
        <button class="btn-menu" onclick="alert('Controles:\nEspacio o Clic = Saltar')">OPCIONES</button>
    </div>

</body>
</html>