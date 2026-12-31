# Nortravel

Prototipo web de una empresa de transporte ficticia. Es un proyecto del colegio de 2016, corregido en 2026 para que corra en versiones actuales de PHP.

> **Es un prototipo visual, no un sistema terminado.** Las pantallas no se conectan a la base de datos y no guardan reservas ni planillas.

**Demo:** <https://kristerch65.github.io/nortravel/index.html> (solo el sitio HTML; GitHub Pages no ejecuta PHP).

## Qué hace

- **Sitio web (`sitio/`)**: inicio, visión, misión, compromiso, unidades y formulario de reserva.
- **Pantallas de transporte (`transporte/`)**:
  - `entrada.php`: ruta, tipo de transporte, conductor y hora.
  - `salida.php`: ruta, tipo de transporte, conductor y hora de salida.
  - Al enviar un formulario, la página vuelve a mostrar lo que escribiste.
- **Base de datos (`base-de-datos/nortravel.sql`)**: tabla `transporte` con datos de ejemplo inventados.

## Capturas

![Inicio](docs/capturas/inicio.png)
![Reserva](docs/capturas/reserva.png)
![Unidades](docs/capturas/unidades.png)
![Entrada de transporte](docs/capturas/entrada.png)
![Salida de transporte](docs/capturas/salida.png)

## Hecho con

- HTML generado con Web Page Maker
- PHP
- MySQL

## Requisitos

- PHP 7 o superior (probado con PHP 8.3)
- Opcional: MySQL o MariaDB (el script se probó con MariaDB 10.11)

## Instalación

1. Cloná o descargá este repositorio.
2. Abrí una terminal en la carpeta del proyecto.

No hay dependencias que instalar.

## Cómo correrlo

```bash
php -S localhost:8000
```

Después abrí en el navegador:

- Sitio: <http://localhost:8000/sitio/index.html>
- Entrada: <http://localhost:8000/transporte/entrada.php>
- Salida: <http://localhost:8000/transporte/salida.php>

### Base de datos (opcional)

Las pantallas no la necesitan. Para revisar la estructura:

```bash
mysql -u root -p -e "CREATE DATABASE nortravel"
mysql -u root -p nortravel < base-de-datos/nortravel.sql
```

## Limitaciones conocidas

- "Reservar Ahora" no guarda la reserva.
- "Crear planilla", "Llenar planilla" y "Modificar datos" solo reenvían el formulario.
- Los botones "Salir" no tienen acción.
- El diseño usa posiciones fijas y no se adapta a celulares.

## Qué se corrigió en 2026

- Los formularios PHP ahora leen los datos enviados y los muestran escapados.
- `salida.php` se envía a la dirección correcta.
- Los botones de planilla quedaron conectados a su formulario.
- "Reservar Boleto" abre la reserva y "Nuestro Compromiso" abre su página.
- Los archivos pasaron a UTF-8 para que las tildes se vean bien.
- Se agregaron títulos y un aviso de que la empresa es ficticia.
- Se quitó un `.htaccess` que mostraba los errores de PHP en pantalla.

## Publicación

Cada push a `main` publica la carpeta `sitio/` en GitHub Pages con `.github/workflows/pages.yml`.

## Créditos

Proyecto del colegio. Programación: [KristerCh65](https://github.com/KristerCh65). Las fotos originales se reemplazaron por dibujos propios.
