# 🎮 Geometry Dash (PHP)

Juego estilo *Geometry Dash* hecho con **PHP + HTML5 Canvas + JavaScript**.
Un cubo corre y salta sobre pinchos, paredes y obstáculos flotantes. Cuenta con menú principal, selección de nivel y música de fondo.

## 🕹️ Niveles

| Nivel | Dificultad |
|-------|------------|
| 1 | Principiante |
| 2 | Normal |
| 3 | IMPOSIBLE |

El nivel se pasa por la URL (`juego.php?nivel=1`, `?nivel=2` o `?nivel=3`) y PHP configura la velocidad del juego según el nivel elegido.

## 🎯 Controles

- **Barra espaciadora** o **clic del mouse** → saltar.
- **SALIR** → vuelve a la selección de niveles.

## ✅ Requisitos

- **PHP 8.x** (o cualquier versión reciente).
- Un navegador moderno (Chrome, Edge, Firefox, Brave).
- Conexión a internet: la imagen de fondo se carga desde una URL externa.

> ⚠️ Los archivos `.php` **no se pueden abrir con doble clic**. Tienen que ejecutarse a través de un servidor para que PHP funcione.

## ▶️ Cómo ejecutarlo

### Opción 1: servidor integrado de PHP (sin XAMPP)

1. Descarga o clona este repositorio:
   ```bash
   git clone https://github.com/stringbeangymmaster/GEOMETRY-DE-TEMU-.git
   ```
2. Entra a la carpeta del proyecto:
   ```bash
   cd GEOMETRY-DE-TEMU-
   ```
3. Inicia el servidor:
   ```bash
   php -S localhost:8080
   ```
4. Abre en el navegador:
   ```
   http://localhost:8080/index.php
   ```
5. Para detener el servidor, pulsa `Ctrl + C` en la consola.

> Si no tienes PHP en el PATH de Windows, usa la ruta completa, por ejemplo `C:\php\php.exe -S localhost:8080`.

### Opción 2: con XAMPP

1. Copia la carpeta del proyecto dentro de `C:\xampp\htdocs\` (por ejemplo `C:\xampp\htdocs\juego`).
2. Inicia **Apache** desde el panel de control de XAMPP.
3. Abre en el navegador:
   ```
   http://localhost/juego/index.php
   ```

## 📁 Estructura del proyecto

```
juego/
├── index.php      # Menú principal
├── niveles.php    # Selección de nivel
├── juego.php      # Lógica del juego (PHP + Canvas + JS)
├── musica.mp3     # Música de fondo
├── imagees.png    # Imagen de los pinchos
├── durazno.png    # Imagen de las paredes
└── berenjena.png  # Imagen de los obstáculos flotantes
```

## 🛠️ Problemas frecuentes

- **Se ve el código PHP en el navegador:** abriste el archivo con doble clic. Usa uno de los métodos de arriba.
- **El puerto ya está en uso:** cambia el puerto, por ejemplo `php -S localhost:8090`.
- **No suena la música:** el navegador bloquea el audio hasta que hagas la primera interacción. Pulsa espacio o haz clic.
- **El cubo o el suelo se ven desalineados:** restablece el zoom del navegador con `Ctrl + 0`.

## 👤 Autor

Proyecto creado por **Ian Rojas Taipe**.
