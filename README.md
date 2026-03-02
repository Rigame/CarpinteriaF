# Carpintería Fernando - Sistema Web

## Descripción
Sistema web desarrollado en PHP + MySQL que permite gestionar muebles mediante un CRUD completo con autenticación y roles.

## Tecnologías utilizadas
- PHP
- MySQL
- XAMPP
- HTML5
- CSS3

## Funcionalidades
- Login con validación por roles (admin / cliente)
- CRUD completo de muebles
- Encriptación de contraseñas con password_hash()
- Validación de sesiones con PHP
- Base de datos relacional (MySQL)

## Roles
ADMIN:
- Crear muebles
- Editar muebles
- Eliminar muebles
- Visualizar muebles

CLIENTE:
- Solo visualizar muebles

## Cómo ejecutar el proyecto

1. Instalar XAMPP
2. Copiar la carpeta del proyecto en:
   C:\xampp\htdocs\
3. Iniciar Apache y MySQL
4. Crear base de datos llamada: carpinteria
5. Importar las tablas necesarias
6. Abrir en navegador:
   http://localhost/CARPINTERIAF