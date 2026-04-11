-- 1. Creamos la tabla de usuarios
CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY, --Serial lo hace autoincremental, por tanto único y por tanto valido para una primary key
    username VARCHAR(50) NOT NULL UNIQUE, -- El nombre de usuario debe ser único
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP --Como tiene un valor por default, no hace falta pasarlo en insert
);

-- 2. Creamos la tabla de contactos
CREATE TABLE contactos (
    id SERIAL PRIMARY KEY,
    usuario_id INT NOT NULL, --saqui guardaremos la clave externa que relaciona cada contacto con un usuario específico
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE --Establecemos la relacion de clave forante y le decimos que si se elimina un usuario, se eliminen también sus contactos asociados
);