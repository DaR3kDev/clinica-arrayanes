# Arrayanes Citas · entorno de desarrollo

Aplicativo del seminario de Seguridad de Software y Bases de Datos (Cotecnova). La organización y todos los datos son ficticios.

PHP no se compila: Apache lo interpreta en cada petición. Para trabajar sin instalar PHP ni MySQL en el equipo se usa Docker, que levanta tres contenedores:

| Servicio | Imagen | Para qué |
|---|---|---|
| `web` | `docker/php` (`php:8.5-apache` + `pdo_mysql`) | Sirve la carpeta `src/` en `/arrayanes/`. Los cambios en los `.php` se ven al recargar, sin reconstruir |
| `db` | `docker/mysql` (`mysql:8.4`) | Carga `db/arrayanes_respaldo.sql` la primera vez que arranca |
| `phpmyadmin` | `phpmyadmin:5.2` | Ver y administrar la base desde el navegador, en http://localhost:8081 |

## Organización

```text
src/                    aplicativo PHP (lo único que se publica)
docker-compose.yml      une los servicios: puertos, variables y volúmenes
.env.example            plantilla de variables (.env no se sube)
docker/php/             imagen de PHP y Apache: Dockerfile, php.ini, arrayanes.conf
docker/mysql/           imagen de MySQL: Dockerfile, my.cnf
db/                     respaldo SQL que se carga la primera vez
docs/LEEME.txt          LEEME del respaldo con las cuentas de prueba (no se sube)
```

Cada servicio se construye solo con su carpeta y se puede reconstruir por separado:

```powershell
docker compose up -d --build web
```

```powershell
docker compose up -d --build db
```

Los datos de MySQL están en el volumen `datos_mysql`, así que reconstruir la imagen no los borra.

## Primer uso

1. Instalar y abrir Docker Desktop.
2. Copiar las variables y cambiar las contraseñas:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Levantar el entorno:

   ```powershell
   docker compose up -d --build
   ```

4. Abrir http://localhost:8080/arrayanes/ e ingresar con las cuentas de prueba de `docs/LEEME.txt`. Ese archivo no está en git: se pide al grupo o se copia del respaldo del docente. Donde dice `codigo/`, aquí es `src/`.

## Qué contraseña va en cada sitio

| Dónde se entra | Usuario y contraseña | Dónde están |
|---|---|---|
| Aplicativo, http://localhost:8080/arrayanes/ | Una cuenta de prueba por rol | `docs/LEEME.txt` |
| phpMyAdmin, http://localhost:8081, y DBeaver | `DB_USER` y `DB_PASS` | `.env` |
| MySQL como administrador | `root` y `MYSQL_ROOT_PASSWORD` | `.env` |

`.env` y `docs/LEEME.txt` no se suben a git ni aparecen en el informe, las capturas o la bitácora. Las claves de la base solo se aplican al crearla: si se cambian después en `.env`, hay que cambiarlas también en MySQL o volver a crear la base.

## Comandos del día a día

| Qué | Comando |
|---|---|
| Revisar la sintaxis de un archivo (el `php -l` de la guía) | `docker compose exec web php -l admisiones/pacientes.php` |
| Ver errores de Apache y PHP | `docker compose logs -f web` |
| Consola de MySQL | `docker compose exec db mysql -u root -p arrayanes` |
| Detener sin borrar datos | `docker compose down` |
| Volver la base al respaldo original | `docker compose down -v` y luego `docker compose up -d` |

Para un cliente gráfico (DBeaver, Workbench) la base escucha en `127.0.0.1:3307`.

## Diferencias con el servidor del laboratorio

- El aplicativo se conecta con la cuenta `DB_USER` de `.env`, que solo tiene permisos sobre la base `arrayanes`. El `config.php` original usa `root` por defecto (indicio I-13). Las pruebas de privilegios de la base se hacen en la VM, no aquí.
- No hay Nginx, TLS, UFW ni Fail2ban: los controles de los módulos 2 y 3 se miden en la VM. Este entorno sirve para leer, corregir y probar el código.
- Los puertos solo escuchan en `127.0.0.1`, así que nadie de la red puede entrar.
- Al contenedor web solo entra `src/`; `.env`, `db/`, `docker/` y `.git/` quedan fuera del sitio. A la VM también se copia solo el contenido de `src/`. `uploads/resultados/` sigue abierto como en el original (indicio I-06).
