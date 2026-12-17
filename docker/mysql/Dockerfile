# Base de datos de Arrayanes Citas: MySQL
# La versión se toma de MYSQL_VERSION en .env (el laboratorio usa MySQL 8.4)
ARG MYSQL_VERSION=8.4
FROM mysql:${MYSQL_VERSION}

# Se copia dentro de la imagen: montado desde Windows queda con permisos de
# escritura para todos y MySQL lo ignora.
COPY --chmod=644 my.cnf /etc/mysql/conf.d/arrayanes.cnf
