# Sistema de Registro Web Contenerizado (PHP + Apache + FreeDB)

Aplicación web de registro de usuarios desarrollada en **PHP** con envío de correos mediante **PHPMailer**, contenerizada con **Docker / Docker Compose**, conectada a un servidor externo **FreeDB (MySQL/MariaDB)** y desplegada en **Microsoft Azure App Service**.

## Arquitectura del Servicio
- **Contenedor Web (`web`):** Servidor Apache + PHP (`Dockerfile`) expuesto en el puerto `80`.
- **Base de Datos Externa:** Servidor relacional remoto en **FreeDB** (puerto `3306`) conectado vía TCP/IP mediante variables de entorno.
- **Seguridad:** Credenciales aisladas en `.env` (excluido mediante `.gitignore`), utilizando `.env.example` como plantilla pública.

## Despliegue desde Cero
1. Clonar el repositorio:
   ```bash
   git clone https://github.com/Omrc77321/sistema-registro-php.git
   cd sistema-registro-php
   ```
2. Configurar variables de entorno (colocando los datos de FreeDB en `.env`):
   ```bash
   copy .env.example .env
   ```
3. Levantar el contenedor web:
   ```bash
   docker compose up -d --build
   ```

## Respaldo y Restauración de Base de Datos (FreeDB)
- **Generar respaldo remoto:**
  ```bash
  mysqldump -h sql.freedb.tech -P 3306 -u TU_USUARIO_FREEDB -p TU_BD_FREEDB > respaldo.sql
  ```
- **Restaurar respaldo en FreeDB:**
  ```bash
  mysql -h sql.freedb.tech -P 3306 -u TU_USUARIO_FREEDB -p TU_BD_FREEDB < respaldo.sql
  ```