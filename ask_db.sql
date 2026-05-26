DROP DATABASE IF EXISTS ask_db;
CREATE DATABASE ask_db;
USE ask_db;


CREATE TABLE usuario(
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('empleado','administrador','repartidor') NOT NULL
);

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    telefono VARCHAR(20),
    direccion VARCHAR(200),
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES usuario(id_user)
);

CREATE TABLE restaurantes (
    id_restaurante INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    direccion VARCHAR(200),
    telefono VARCHAR(20)
);

-- productos
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    precio DECIMAL(10,2),
    id_restaurante INT,
    FOREIGN KEY (id_restaurante) REFERENCES restaurantes(id_restaurante)
);


CREATE TABLE repartidores (
    id_repartidor INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    telefono VARCHAR(20), 
	estado ENUM('activo','ocupado','inactivo') DEFAULT 'activo',
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES usuario(id_user)
);

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    id_restaurante INT,
    id_repartidor INT,
    fecha DATETIME,
    total DECIMAL(10,2),
    estado ENUM('pendiente','en camino','completado') DEFAULT 'pendiente', 
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_restaurante) REFERENCES restaurantes(id_restaurante),
    FOREIGN KEY (id_repartidor) REFERENCES repartidores(id_repartidor)
);


CREATE TABLE detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_producto INT,
    cantidad INT,
    precio DECIMAL(10,2),
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- admins

insert into usuario(nombre,contrasena,rol)
values('Manuel','1234m','administrador');

insert into usuario(nombre,contrasena,rol)
values('Ado','12345','administrador');


-- lcliente
INSERT INTO usuario(nombre, contrasena, rol)
VALUES ('Juan Lopez ', '1234', 'empleado');

INSERT INTO clientes(nombre, telefono, direccion, id_user)
VALUES ('juan', '7777-8888', 'san miguel', 2);


INSERT INTO restaurantes(nombre, direccion, telefono)
VALUES ('Burger House', 'centro', '2222-2222');


INSERT INTO restaurantes(nombre, direccion, telefono)
VALUES ('Pollo Campero', 'centro', '2242-9222');

INSERT INTO productos(nombre, precio, id_restaurante)
VALUES 
('Hamburguesa', 5.00, 1),
('Papas', 2.50, 1),
('Soda', 1.50, 1);

 select* from usuario ; 
