# Sistema Web de Usuarios

## Descripción breve del sistema

Este sistema web fue desarrollado con PHP y MySQL.  

Su función es permitir que los usuarios puedan crear una cuenta, iniciar sesión y acceder a un perfil privado donde pueden actualizar su información y cambiar su contraseña de forma segura.

---

# Requisitos

Para usar el proyecto se necesita:

- PHP
- MySQL
- XAMPP
- phpMyAdmin
- Navegador web
- Visual Studio Code

---

# Pasos para instalar y probar localmente

## Paso 1

Mover la carpeta del proyecto a:

```txt
C:/xampp/htdocs/
```

---

## Paso 2

Abrir XAMPP y activar:

- Apache
- MySQL

---

## Paso 3

Entrar a phpMyAdmin:

```txt
http://localhost/phpmyadmin
```

y crear una base de datos llamada:

```txt
sistema_login
```

---

## Paso 4

Ejecutar este comando SQL:

```sql
CREATE TABLE usuarios (

    id INT AUTO_INCREMENT PRIMARY KEY,

    cedula VARCHAR(20) NOT NULL,

    nombre VARCHAR(100) NOT NULL,

    correo VARCHAR(100) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    rol VARCHAR(20) DEFAULT 'usuario',

    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Paso 5

Abrir el sistema desde el navegador:

```txt
http://localhost/sistema_login
```