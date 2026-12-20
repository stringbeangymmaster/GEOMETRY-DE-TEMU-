<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geometry Dash - Seleccionar Nivel</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            background: #0b0b1a;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }
        h2 {
            font-size: 36px;
            text-shadow: 2px 2px #000;
            margin-bottom: 40px;
        }
        .grid-niveles {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        .card-nivel {
            width: 180px;
            padding: 25px;
            text-align: center;
            background: #161630;
            border: 3px solid #333;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: all 0.3s;
        }
        .nivel-1 { border-color: #00ff66; }
        .nivel-2 { border-color: #ffcc00; }
        .nivel-3 { border-color: #ff0055; }

        .card-nivel:hover {
            transform: translateY(-10px);
            background: #22224d;
        }
        .btn-volver {
            margin-top: 40px;
            color: #aaa;
            text-decoration: none;
            font-size: 18px;
        }
        .btn-volver:hover { color: white; }
    </style>
</head>
<body>

    <h2>SELECCIONA TU NIVEL</h2>

    <div class="grid-niveles">
        <!-- Pasamos el número de nivel por la URL mediante PHP -->
        <a href="juego.php?nivel=1" class="card-nivel nivel-1">
            <div style="font-size: 24px; color: #00ff66;">NIVEL 1</div>
            <p style="color: #aaa; font-size: 14px; margin: 10px 0 0 0;">Fácil<br>(Velocidad Lenta)</p>
        </a>

        <a href="juego.php?nivel=2" class="card-nivel nivel-2">
            <div style="font-size: 24px; color: #ffcc00;">NIVEL 2</div>
            <p style="color: #aaa; font-size: 14px; margin: 10px 0 0 0;">Medio<br>(Lluvia de objetos)</p>
        </a>

        <a href="juego.php?nivel=3" class="card-nivel nivel-3">
            <div style="font-size: 24px; color: #ff0055;">NIVEL 3</div>
            <p style="color: #aaa; font-size: 14px; margin: 10px 0 0 0;">IMPOSIBLE<br>(Velocidad Extrema)</p>
        </a>
    </div>

    <a href="index.php" class="btn-volver">← Volver al menú</a>

</body>
</html>