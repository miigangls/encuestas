# Encuestas — Sistema de encuestas en PHP y MySQL

Sistema de encuestas hecho desde cero: crear encuestas con varias opciones, votar y ver los resultados con barras de porcentaje.

## Stack

- **PHP 5.6** + PDO (sin framework)
- **MySQL 5.6**
- **Bootstrap 3.3** (CDN)
- **jQuery 1.11**
- **Docker** (opcional, para correrlo hoy)

## Estructura

```
├── app/
│   ├── config.php       # Configuración y credenciales (desde .env)
│   ├── db.php           # Conexión PDO
│   ├── env.php          # Carga del archivo .env
│   └── helpers.php      # escape, redirecciones, flash, porcentajes
├── views/               # header y footer compartidos
├── assets/              # CSS propio
├── encuestas.sql        # Dump de la base de datos (con datos de ejemplo)
├── index.php            # Listado de encuestas + formulario de creación
└── encuesta.php         # Votar y ver resultados
```

## Configuración

```bash
cp .env.example .env
```

```env
DB_HOST=db
DB_NAME=encuestasdb
DB_USER=root
DB_PASS=
```

> Sin Docker usa `DB_HOST=127.0.0.1`. El dump `encuestas.sql` sí va en el repo.

## Correr con Docker

```bash
docker compose up -d --build
```

| Servicio   | URL                    |
|------------|------------------------|
| App        | http://localhost:8100/ |
| phpMyAdmin | http://localhost:8101/ |
| MySQL      | localhost:3319         |

## Funcionalidades

- Crear encuestas con 2 a 4 opciones
- Votar por una opción
- Resultados con barras de porcentaje (Bootstrap progress bars)
- Conteo total de votos por encuesta
