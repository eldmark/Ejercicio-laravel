# Restaurante Reservation System - Laravel

Sistema de gestion de reservas para restaurante con Laravel y Docker.

## Requerimientos

- Docker Desktop instalado y encendido.
- Docker Compose v2 (incluido en Docker Desktop).
- PowerShell (Windows).
- Composer instalado en host (para ejecutar scripts de composer).

Puertos usados por defecto en este proyecto:

- App Laravel: 80
- Vite: 5174
- MySQL: 3310

Si alguno esta ocupado, el script de arranque busca un puerto libre y actualiza .env automaticamente.

## Laboratorio: Modelado de Dominio con Eloquent

Este proyecto cumple con los siguientes requerimientos:

1.  **10 Tablas y Migraciones**: Se implementaron tablas para `users`, `employees`, `roles`, `tables`, `reservations`, `reservation_table`, `time_slots`, `statuses`, `payments` y `reviews`. Todas con métodos `up()` y `down()`.
2.  **Modelos Eloquent**: 10 modelos creados, incluyendo el modelo pivot `ReservationTable`. Todos cuentan con `$fillable` y `$casts`.
3.  **Relaciones**: Se definieron más de 5 relaciones (1:1, 1:N, N:M) en ambos modelos involucrados.
4.  **Consultas Eloquent**: Se implementaron 5 consultas demo en `ReservationController`.
5.  **Eager Loading**: Se utiliza en la consulta de reservas con mesas para evitar el problema N+1.
6.  **Seeder**: `DatabaseSeeder` genera más de 10,000 registros coherentes.

### Endpoints de Prueba

#### Consultas Requeridas (Demo)
- `GET /demo/user/{id}/reservations`: Reservas de un usuario (Filtro y Orden).
- `GET /demo/reservations-tables`: Reservas con sus mesas (Eager Loading).
- `GET /demo/confirmed`: Reservas con estado "Confirmed" (Filtro por relación).
- `GET /demo/large-tables`: Mesas con capacidad >= 4 (Filtro simple).
- `GET /demo/reviews-users`: Reviews con datos de usuario (Relación).

#### CRUD Reservas
- `GET /reservations`: Listado paginado.
- `POST /reservations`: Crear reserva.
- `GET /reservations/{id}`: Detalle de reserva.
- `PUT /reservations/{id}`: Actualizar reserva.
- `DELETE /reservations/{id}`: Eliminar reserva.

## Comando unico para levantar todo

Ejecuta desde la raiz del proyecto:

```bash
composer run docker:up-project
```

Este comando ejecuta automaticamente:

1. Crea .env si no existe.
2. Levanta Docker Compose.
3. Instala dependencias PHP.
4. Genera APP_KEY y limpia cache.
5. Ejecuta migraciones.
6. (Opcional) Ejecuta seeders si se llama con -Seed:$true.
7. Instala dependencias Node y levanta Vite.

Nota: el script detecta conflictos de puertos y ajusta APP_PORT, VITE_PORT y FORWARD_DB_PORT automaticamente.

Al finalizar, deberias tener:

- URL de aplicacion mostrada en consola (ejemplo: http://localhost:80).
- URL de Vite mostrada en consola (ejemplo: http://localhost:5174).

## Cambios concretos aplicados durante la puesta en marcha

1. Se ajustaron puertos en Docker para evitar conflictos comunes:
   - Vite expone por defecto 5174.
   - MySQL del contenedor expone por defecto 3310 en host.
   - El script ahora reasigna puertos automaticamente si ya estan en uso.
2. Se agrego VIEW_COMPILED_PATH=/tmp/laravel-views en .env para evitar el error de compilacion de vistas en el contenedor.
3. Se ejecutaron migraciones dentro del contenedor para crear todas las tablas.
4. Se instalo Node dentro del contenedor para resolver el error vite: not found.
5. Se agrego script automatizado en scripts/up-project.ps1 y comando de composer docker:up-project.

## Comandos utiles

- Detener el entorno:

```bash
docker compose down
```

- Levantar sin seeders:

```bash
powershell -ExecutionPolicy Bypass -File ./scripts/up-project.ps1 -Seed:$false
```

- Levantar con migracion limpia y seed:

```bash
powershell -ExecutionPolicy Bypass -File ./scripts/up-project.ps1 -Fresh -Seed:$true
```
