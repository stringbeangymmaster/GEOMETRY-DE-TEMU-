<?php
// Capturar el nivel de la URL, si no hay ninguno por defecto es el 1
$nivel = isset($_GET['nivel']) ? (int)$_GET['nivel'] : 1;

// Configurar las variables del juego según el nivel en PHP
switch ($nivel) {
    Case 3:
        $velocidadInicial = 12;
        $frecuenciaObstaculos = 30; // Muy rápido
        $probabilidad = 0.12;       // Salen casi seguidos
        $nombreNivel = "Nivel 3: IMPOSIBLE";
        Break;
    Case 2:
        $velocidadInicial = 8;
        $frecuenciaObstaculos = 40; 
        $probabilidad = 0.09;       
        $nombreNivel = "Nivel 2: Normal";
        Break;
    Case 1:
    Default:
        $velocidadInicial = 6;
        $frecuenciaObstaculos = 65; 
        $probabilidad = 0.04;       
        $nombreNivel = "Nivel 1: Principiante";
        Break;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geometry Dash - <?php echo $nombreNivel; ?></title>
    <style>
        html, body {
            margin: 0; padding: 0; width: 100%; height: 100%;
            overflow: hidden; background-color: #000; font-family: Arial, sans-serif;
        }
        canvas { display: block; background-color: #0d3f00; }
        .interfaz {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            text-align: center; color: white; pointer-events: none; user-select: none;
        }
        h1 { margin: 0; font-size: 24px; text-shadow: 2px 2px #000; }
        .btn-salir {
            position: absolute; top: 20px; right: 20px;
            padding: 10px 20px; background: #ff0055; color: white;
            text-decoration: none; font-weight: bold; border-radius: 5px; box-shadow: 2px 2px 5px #000;
        }
    </style>
</head>
<body>

    <div class="interfaz">
        <h1><?php echo $nombreNivel; ?></h1>
    </div>

    <!-- Botón para regresar a los niveles -->
    <a href="niveles.php" class="btn-salir">SALIR</a>

    <audio id="musicaFondo" src="musica.mp3" loop></audio>
    <canvas id="gameCanvas"></canvas>

    <script>
        const canvas = document.getElementById("gameCanvas");
        const ctx = canvas.getContext("2d");
        
        let fondoCargado = false; let pinchoCargado = false;
        let paredCargado = false; let flotanteCargado = false;

        const imagenFondo = new Image();
        imagenFondo.src = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSjI1EutIMSwVaPRnJtxNcpfbGt_k2qKb5XcqFVU1MyEvytMXu1vgv5PTc&s=10";
        imagenFondo.onload = () => fondoCargado = true;

        const imgPincho = new Image(); imgPincho.src = "imagees.png"; 
        imgPincho.onload = () => pinchoCargado = true;

        const imgPared = new Image(); imgPared.src = "durazno.png";
        imgPared.onload = () => paredCargado = true;

        const imgFlotante = new Image(); imgFlotante.src = "berenjena.png";
        imgFlotante.onload = () => flotanteCargado = true;

        let fondoX = 0; let velocidadFondo = 2; let anguloFlotante = 0; 
        const musica = document.getElementById("musicaFondo");
        musica.volume = 0.4;

        function ajustarPantalla() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
        ajustarPantalla(); window.addEventListener("resize", ajustarPantalla);

        function obtenerSueloY() { return canvas.height - 150; }

        const cubo = {
            x: 150, y: obtenerSueloY(), tamano: 50, color: "#00ffcc",
            velocidadY: 0, gravedad: 1.4, fuerzaSalto: -19,     
            enElSuelo: false, angulo: 0, velocidadGiro: 5
        };

        let obstaculos = [];
        let fotogramasDesdeUltimoObstaculo = 0;
        let puntuacion = 0;
        let juegoTerminado = false;

        // 💥 PROYECTADO DESDE PHP: Configuración dinámica del nivel
        let velocidadGlobal = <?php echo $velocidadInicial; ?>; 
        const FRECUENCIA_MINIMA = <?php echo $frecuenciaObstaculos; ?>;
        const PROBABILIDAD_SPAWN = <?php echo $probabilidad; ?>;

        function crearObstaculo() {
            const SUELO_Y = obtenerSueloY();
            const tipoAleatorio = Math.floor(Math.random() * 3);
            if (tipoAleatorio === 0) {
                obstaculos.push({ tipo: "pincho", x: canvas.width, y: SUELO_Y + 15, ancho: 35, alto: 35 });
            } else if (tipoAleatorio === 1) {
                obstaculos.push({ tipo: "pared", x: canvas.width, y: SUELO_Y - 10, ancho: 45, alto: 60 });
            } else {
                obstaculos.push({ tipo: "flotante", x: canvas.width, y: SUELO_Y - 70, ancho: 50, alto: 50 });
            }
        }

        function saltar() {
            if (musica.paused && !juegoTerminado) { musica.play().catch(e => {}); }
            if (cubo.enElSuelo && !juegoTerminado) { cubo.velocidadY = cubo.fuerzaSalto; cubo.enElSuelo = false; }
            if (juegoTerminado) { reiniciarJuego(); }
        }

        window.addEventListener("keydown", (e) => { if (e.code === "Space") saltar(); });
        window.addEventListener("mousedown", saltar);

        function reiniciarJuego() {
            cubo.y = obtenerSueloY(); cubo.velocidadY = 0; cubo.angulo = 0; cubo.enElSuelo = true;
            obstaculos = []; fondoX = 0; fotogramasDesdeUltimoObstaculo = 0; puntuacion = 0;
            juegoTerminado = false;
            velocidadGlobal = <?php echo $velocidadInicial; ?>; // Reset a velocidad del nivel
            musica.currentTime = 0; musica.play().catch(e => {});          
            buclePrincipal();
        }

        function buclePrincipal() {
            if (juegoTerminado) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const SUELO_Y = obtenerSueloY();

            if (fondoCargado) {
                fondoX -= velocidadFondo;
                if (fondoX <= -canvas.width) fondoX = 0;
                ctx.drawImage(imagenFondo, fondoX, 0, canvas.width, canvas.height);
                ctx.drawImage(imagenFondo, fondoX + canvas.width, 0, canvas.width, canvas.height);
            }

            cubo.velocidadY += cubo.gravedad; cubo.y += cubo.velocidadY;
            if (cubo.y >= SUELO_Y) {
                cubo.y = SUELO_Y; cubo.velocidadY = 0; cubo.enElSuelo = true;
                cubo.angulo = Math.round(cubo.angulo / 90) * 90;
            } else { cubo.angulo += cubo.velocidadGiro; }

            anguloFlotante += 5;

            // Spawn adaptativo usando los datos de PHP
            fotogramasDesdeUltimoObstaculo++;
            if (fotogramasDesdeUltimoObstaculo > FRECUENCIA_MINIMA) {
                if (Math.random() < PROBABILIDAD_SPAWN || fotogramasDesdeUltimoObstaculo > FRECUENCIA_MINIMA + 50) {
                    crearObstaculo();
                    fotogramasDesdeUltimoObstaculo = 0;
                }
            }

            for (let i = obstaculos.length - 1; i >= 0; i--) {
                let obs = obstaculos[i]; obs.x -= velocidadGlobal;
                if (obs.x + obs.ancho < 0) {
                    obstaculos.splice(i, 1); puntuacion++;
                    velocidadGlobal += 0.15; continue;
                }
                if (cubo.x < obs.x + obs.ancho && cubo.x + cubo.tamano > obs.x && cubo.y < obs.y + obs.alto && cubo.y + cubo.tamano > obs.y) {
                    juegoTerminado = true; musica.pause();
                }
            }

            // Suelo
            ctx.fillStyle = "#111"; ctx.fillRect(0, SUELO_Y + cubo.tamano, canvas.width, canvas.height);

            // Dibujar Obstáculos
            for (let obs of obstaculos) {
                if (obs.tipo === "pincho") {
                    if (pinchoCargado) ctx.drawImage(imgPincho, obs.x, obs.y, obs.ancho, obs.alto);
                    else { ctx.fillStyle = "red"; ctx.fillRect(obs.x, obs.y, obs.ancho, obs.alto); }
                } else if (obs.tipo === "pared") {
                    if (paredCargado) ctx.drawImage(imgPared, obs.x, obs.y, obs.ancho, obs.alto);
                    else { ctx.fillStyle = "orange"; ctx.fillRect(obs.x, obs.y, obs.ancho, obs.alto); }
                } else if (obs.tipo === "flotante") {
                    ctx.save(); ctx.translate(obs.x + obs.ancho / 2, obs.y + obs.alto / 2); ctx.rotate((anguloFlotante * Math.PI) / 180);
                    if (flotanteCargado) ctx.drawImage(imgFlotante, -obs.ancho / 2, -obs.alto / 2, obs.ancho, obs.alto);
                    else { ctx.fillStyle = "purple"; ctx.fillRect(-obs.ancho / 2, -obs.alto / 2, obs.ancho, obs.alto); }
                    ctx.restore();
                }
            }

            // Cubo
            ctx.save(); ctx.translate(cubo.x + cubo.tamano / 2, cubo.y + cubo.tamano / 2); ctx.rotate((cubo.angulo * Math.PI) / 180);
            ctx.fillStyle = cubo.color; ctx.fillRect(-cubo.tamano / 2, -cubo.tamano / 2, cubo.tamano, cubo.tamano);
            ctx.restore();

            // Score
            ctx.textAlign = "left"; ctx.fillStyle = "white"; ctx.font = "bold 24px Arial"; ctx.fillText("SCORE: " + puntuacion, 30, 50);

            if (juegoTerminado) {
                ctx.fillStyle = "rgba(0, 0, 0, 0.85)"; ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = "#ff0055"; ctx.font = "bold 50px Arial"; ctx.textAlign = "center";
                ctx.fillText("¡GAME OVER!", canvas.width / 2, canvas.height / 2 - 20);
                return;
            }
            requestAnimationFrame(buclePrincipal);
        }
        buclePrincipal();
    </script>
</body>
</html>