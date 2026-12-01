@"
# Sistema de Registro Web Contenerizado (PHP + Apache + MariaDB)

Aplicación web de registro y gestión de usuarios desarrollada en **PHP** con envío de correos mediante **PHPMailer**, contenerizada con **Docker / Docker Compose** y desplegada en **Microsoft Azure App Service**.

## Arquitectura del Servicio
- **Web (`web`):** Servidor Apache + PHP (`Dockerfile`) expuesto en el puerto `80`.
- **Base de Datos (`db`):** Servicio MariaDB/MySQL (`docker-compose.yml`) en el puerto interno `3306` con volumen persistente.
- **Seguridad:** Credenciales aisladas en `.env` (excluido por `.gitignore`), usando `.env.example` como plantilla.

## Despliegue desde Cero
1. Clonar el repositorio:
   \`\`\`bash
   git clone https://github.com/Omrc77321/sistema-registro-php.git
   cd sistema-registro-php
   \`\`\`
2. Configurar variables de entorno:
   \`\`\`bash
   copy .env.example .env
   \`\`\`
3. Levantar los contenedores:
   \`\`\`bash
   docker compose up -d --build
   \`\`\`

## Respaldo y Restauración de Base de Datos
- **Generar respaldo:**
  \`\`\`bash
  docker exec -t NOMBRE_CONTENEDOR_DB mysqldump -u root -pTU_PASSWORD NOMBRE_BD > respaldo.sql
  \`\`\`
- **Restaurar respaldo:**
  \`\`\`bash
  docker exec -i NOMBRE_CONTENEDOR_DB mysql -u root -pTU_PASSWORD NOMBRE_BD < respaldo.sql
  \`\`\`
"@ | Out-File -Encoding utf8 README.md
