-- create database lab;
-- 
-- use lab;
-- 
-- SET FOREIGN_KEY_CHECKS = 0;
-- 
-- -- usuarios
-- drop table if exists users;
-- -- laboratorio
-- drop table if exists laboratories;
-- -- albaranes
-- drop table if exists delivery_notes ; 
-- -- actas
-- drop table if exists acts; 
-- -- facturacion
-- drop table if exists invoicing;
-- -- cambio_de_actas
-- drop table if exists change_acts;
-- -- resultado
-- drop table if exists results;
-- -- acta_ensayo
-- drop table if exists acta_ensayo;
-- -- ensayo
-- drop table if exists ensayo ; 
-- -- numero_ensayo
-- drop table if exists numero_ensayo ;
-- -- clase
-- drop table if exists class ; 
-- -- clase_ensayo
-- drop table if exists clase_ensayo; 
-- -- numero_ensayos
-- drop table if exists numero_ensayos;




-- SET FOREIGN_KEY_CHECKS = 1;





--              tabla usuarios- USERS

CREATE TABLE users (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL,
    user_name varchar(255) NOT NULL,
	email VARCHAR(150) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role ENUM('administrador', 'tecnico', 'revisor') NOT NULL DEFAULT 'tecnico',
	is_active BOOLEAN NOT NULL DEFAULT TRUE,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;
-- sha1 password: 7110eda4d09e062aa5e4a390b0a572ac0d2c0220
-- md5 password: 81dc9bdb52d04dc20036dbd8313ed055
INSERT INTO users (name,  user_name, email, password_hash, role)
VALUES
	('test user', 'user','test.user@limstl.local', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', 'usuario'),
	('admin', 'admin', 'test.admin@limstl.local', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', 'administrador'),
	('Luis Martinez', 'Luis','luis.martinez@limstl.local', '81dc9bdb52d04dc20036dbd8313ed055', 'usuario'),
	('Marta Sanchez', 'Marta', 'marta.sanchez@limstl.local', '81dc9bdb52d04dc20036dbd8313ed055', 'tecnico'),
	('Kike Navarro', 'Kike', 'kike.navarro@limstl.local', '81dc9bdb52d04dc20036dbd8313ed055', 'tecnico'),
	('Elena Ruiz', 'Elena', 'elena.ruiz@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-05', 'usuario'),
	('Pablo Molina', 'Pablo','pablo.molina@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-06', 'tecnico'),
	('Carmen Torres','Carmen', 'carmen.torres@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-07', 'tecnico'),
	('Carmen Serrano', 'Carmen', 'diego.serrano@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-08', 'usuario'),
	('Nuria Lopez','Nuria', 'nuria.lopez@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-09', 'tecnico'),
	('Raul Castro', 'Raul', 'raul.castro@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-10', 'tecnico'),
	('Sara Moreno', 'Sara', 'sara.moreno@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-11', 'administrador'),
	('Adrian Fuentes', 'Adrian', 'adrian.fuentes@limstl.local', '$2b$12$demo-no-usar-en-produccion-12', 'tecnico'),
	('Beatriz Campos', 'Beatriz', 'beatriz.campos@limstl.local', '$2b$12$demo-no-usar-en-produccion-13', 'usuario'),
	('Carlos Paredes', 'Carlos', 'carlos.paredes@limstl.local', '$2b$12$demo-no-usar-en-produccion-14', 'tecnico'),
	('Daniela Gil', 'Daniela', 'daniela.gil@limstl.local', '$2b$12$demo-no-usar-en-produccion-15', 'tecnico'),
	('Esteban Roca', 'Esteban', 'esteban.roca@limstl.local', '$2b$12$demo-no-usar-en-produccion-16', 'usuario'),
	('Fatima Belmonte', 'Fatima', 'fatima.belmonte@limstl.local', '$2b$12$demo-no-usar-en-produccion-17', 'tecnico'),
	('Gabriel Vera', 'Gabriel', 'gabriel.vera@limstl.local', '$2b$12$demo-no-usar-en-produccion-18', 'tecnico'),
	('Helena Vidal', 'Helena', 'helena.vidal@limstl.local', '$2b$12$demo-no-usar-en-produccion-19', 'revisor'),
	('Ivan Pastor', 'Ivan', 'ivan.pastor@limstl.local', '$2b$12$demo-no-usar-en-produccion-20', 'tecnico'),
	('admin', 'Admin', 'julia.mendez@limstl.local', '81dc9bdb52d04dc20036dbd8313ed055', 'administrador');

















--              tabla clients - clientes

-- CREATE TABLE clients (
-- 	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
-- 	name VARCHAR(150) NOT NULL,
-- 	identification_number VARCHAR(30) NOT NULL UNIQUE,
-- 	email VARCHAR(150),
-- 	phone VARCHAR(30),
-- 	address VARCHAR(255),
-- 	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
-- ) ENGINE = InnoDB;
-- INSERT INTO clients (name, identification_number, email, phone, address)
-- VALUES
-- 	('Aguas del Levante, S.A.', 'B20000001', 'contacto@aguaslevante.es', '968000001', 'Avenida Murcia 21, Murcia'),
-- 	('Quimicos Segura, S.L.', 'B20000002', 'laboratorio@quimicossegura.es', '968000002', 'Calle Rio Segura 8, Murcia'),
-- 	('Alimentos Huerta, S.A.', 'B20000003', 'calidad@alimentosh.com', '968000003', 'Camino de la Huerta 14, Murcia'),
-- 	('Ceramicas del Sureste, S.L.', 'B20000004', 'produccion@ceramicassureste.es', '968000004', 'Poligono Industrial Oeste 4, Alcantarilla'),
-- 	('Plastimur, S.A.', 'B20000005', 'calidad@plastimur.es', '968000005', 'Calle Molinos 17, Molina de Segura'),
-- 	('Agricola Campo Alto, S.L.', 'B20000006', 'tecnico@campoalto.es', '968000006', 'Finca Campo Alto, Lorca'),
-- 	('Metalurgica Guadalentin, S.A.', 'B20000007', 'calidad@metalurgicaguadalentin.es', '968000007', 'Avenida del Metal 3, Lorca'),
-- 	('Conservas La Huerta, S.L.', 'B20000008', 'calidad@conservaslahuerta.es', '968000008', 'Calle Conservas 12, Molina de Segura'),
-- 	('Envases Mediterraneo, S.A.', 'B20000009', 'laboratorio@envasesmed.es', '968000009', 'Calle del Embalaje 6, Murcia'),
-- 	('Bioanalisis Sureste, S.L.', 'B20000010', 'info@bioanalisis.es', '968000010', 'Calle Ciencia 5, Murcia'),
-- 	('Laboratorios Costa Calida, S.L.', 'B20000011', 'calidad@costacalida.es', '968000011', 'Avenida de la Ciencia 18, Murcia'),
-- 	('Aceites Sierra Espuna, S.C.', 'F20000012', 'laboratorio@aceitessierra.es', '968000012', 'Camino del Olivar 7, Totana'),
-- 	('Bodegas Valle del Ricote, S.L.', 'B20000013', 'tecnica@valledelricote.es', '968000013', 'Calle de la Bodega 4, Blanca'),
-- 	('Hormigones del Noroeste, S.A.', 'A20000014', 'control@horminoroeste.es', '968000014', 'Poligono Industrial 12, Caravaca'),
-- 	('Lacteos Campo de Cartagena, S.L.', 'B20000015', 'calidad@lacteoscartagena.es', '968000015', 'Carretera de Fuente Alamo 22, Cartagena'),
-- 	('Reciclados Vega Media, S.L.', 'B20000016', 'analisis@recicladosvega.es', '968000016', 'Camino de los Talleres 9, Alguazas'),
-- 	('Cosmetica del Mediterraneo, S.L.', 'B20000017', 'calidad@cosmeticamediterraneo.es', '968000017', 'Calle del Laboratorio 15, Murcia'),
-- 	('Canteras del Altiplano, S.A.', 'A20000018', 'tecnico@canterasaltiplano.es', '968000018', 'Carretera de Yecla km 3, Jumilla'),
-- 	('Frutas Selectas del Segura, S.L.', 'B20000019', 'calidad@frutassegura.es', '968000019', 'Avenida de los Exportadores 6, Cieza'),
-- 	('Depuradora Rio Mula, S.A.', 'A20000020', 'muestras@depuradorariomula.es', '968000020', 'Camino de la Estacion 2, Mula');














--              tabla laboratorio- laboratory

/*
create table laboratorio(
    id_laboratorio int auto_increment,
    nombre_laboratorio varchar(15),
    primary key (id_laboratorio)
);
*/
create table laboratories(
    id int auto_increment,
    name varchar(15),
    address varchar(255),
    sector varchar(255),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    primary key (id)
);

INSERT INTO laboratories (name, address, sector, created_at)
VALUES
    ('NexusLab', 'Calle de la Ciencia 1, Murcia','Innovación y Tecnología', '2025-01-01 00:00:00'),
    ('KuanticaLab', 'Avenida del Laboratorio 5, Molina de Segura' , 'Investigación y Desarrollo', '2025-01-01 00:00:00'),
    ('BioTech Solutions', 'Calle Biotecnología 8, Lorca', 'Biotecnología y Genética', '2025-01-01 00:00:00'),
    ('AquaLab', 'Avenida del Agua 12, Cartagena', 'Sostenibilidad y Medio Ambiente', '2025-01-01 00:00:00'),
    ('EcoLab', 'Calle Ecológica 18, Totana', 'Naturaleza, Sostenibilidad y Biotecnología', '2025-01-01 00:00:00'),
    ('SynLab', 'Calle Quimica 10, Alcantarilla', 'Química y Física', '2025-01-01 00:00:00'),
    ('BioVanguard', 'Avenida Fisica 15, Lorca', 'Biología y Física', '2025-01-01 00:00:00'),
    ('Alba Research', 'Calle Microbiologia 20, Cartagena', 'Biología y Microbiología', '2025-01-01 00:00:00'),
    ('Laboratorios MendEL', 'Avenida Analisis 25, Totana', 'Análisis y Desarrollo', '2025-01-01 00:00:00'),
    ('Vektor Farma', 'Calle Control 30, Jumilla', 'Farmacéutica y Control de Calidad', '2025-01-01 00:00:00'),
    ('Kromos', 'Avenida Calidad 35, Cieza', 'Calidad y Control', '2025-01-01 00:00:00'),
    ('Axioma', 'Calle Investigacion 4₀, Mula', 'Investigación y Desarrollo', '2025-01-01 00:00:00'),
    ('BioPhysis', 'Avenida Desarrollo 45, Blanca', 'Naturaleza, Sostenibilidad y Biotecnología', '2025-01-01 00:00:00'),
    ('TerraLab', 'Calle de la Tierra 1, Murcia', 'Sostenibilidad y Medio Ambiente', '2025-01-01 00:00:00'),
    ('VerdeGen', 'Avenida de la Vida 5, Molina de Segura', 'Biotecnología y Genética', '2025-01-01 00:00:00'),
    ('Aura Research', 'Calle Biologia 10, Alcantarilla', 'Biología y Microbiología', '2025-01-01 00:00:00'),
    ('Helios Lab', 'Avenida Clínica 15, Lorca', 'Medicina y Diagnóstico', '2025-01-01 00:00:00'),
    ('Nadir', 'Calle Industrial 20, Cartagena', 'Vanguardia y Minimalistas (Ideales para startups o I+D)', '2025-01-01 00:00:00'),
    ('Lab Ambiental', 'Avenida Ambiental 25, Totana', 'Vanguardia y Minimalistas (Ideales para startups o I+D)', '2025-01-01 00:00:00'),
    ('Lab Alimentos', 'Calle Alimentos 30, Jumilla', 'Seguridad Alimentaria', '2025-01-01 00:00:00'),
    ('Lab Micro', 'Calle Microbiologia 40, Cartagena', 'Biología y Microbiología', '2025-01-01 00:00:00'),
    ('Lab Materiales', 'Avenida Materiales 5, Lorca', 'Materiales y Tecnología', '2025-01-01 00:00:00'),
    ('Lab Agua', 'Calle Agua 10, Murcia', 'Sostenibilidad y Medio Ambiente', '2025-01-01 00:00:00'),
    ('Helios Lab', 'Avenida Clínica 15, Lorca', 'Medicina y Diagnóstico', '2025-01-01 00:00:00'),
    ('Nadir', 'Calle Industrial 20, Cartagena', 'Vanguardia y Minimalistas (Ideales para startups o I+D)', '2025-01-01 00:00:00'),
    ('Lab Ambiental', 'Avenida Ambiental 25, Totana', 'Vanguardia y Minimalistas (Ideales para startups o I+D)', '2025-01-01 00:00:00'),
    ('Lab Alimentos', 'Calle Alimentos 30, Jumilla', 'Seguridad Alimentaria', '2025-01-01 00:00:00'),
    ('Lab Micro', 'Calle Microbiologia 40, Cartagena', 'Biología y Microbiología', '2025-01-01 00:00:00'),
    ('Lab Materiales', 'Avenida Materiales 5, Lorca', 'Materiales y Tecnología', '2025-01-01 00:00:00'),
    ('Lab Agua', 'Calle Agua 10, Murcia', 'Sostenibilidad y Medio Ambiente', '2025-01-01 00:00:00');





















--              tabla notes - albaran

/*

create table albaran(
    numero_albaran varchar(10),
    id_laboratorio int,
    id_clase int,
    sector_albaran varchar(50),
    parte_albaran varchar(20),
    elemento_albaran varchar(20),
    primary key (numero_albaran,id_laboratorio,id_clase)
);

*/

CREATE TABLE notes (
	id INT AUTO_INCREMENT ,
	number VARCHAR(40) NOT NULL UNIQUE,
	description VARCHAR(255) NOT NULL,
	sector varchar(255) not null,
    file varchar(255) not null,
    element varchar(255),
	status ENUM('recibida', 'en_analisis', 'analizada', 'rechazada') NOT NULL DEFAULT 'recibida',
    sampling_date DATE,
	observations TEXT,
    id_laboratory int not null,
    id_class int not null,
    primary key (id)
) ENGINE = InnoDB;
INSERT INTO notes (number, description, sector, file, element, status, sampling_date, observations, id_laboratory, id_class)
VALUES
    ('ALB0000001', 'Muestra de agua potable', 'Quimica', '2024/diciembre/ALB-001.pdf', 'Elemento 1', 'recibida', '2024-12-01', 'Muestra enviada por cliente Aguas del Levante, S.A.', 1, 1),
    ('ALB0000002', 'Muestra de suelo contaminado', 'Fisica', '2024/diciembre/ALB-002.pdf', 'Elemento 2', 'en_analisis', '2024-12-02', 'Muestra enviada por cliente Quimicos Segura, S.L.', 1, 2),
    ('ALB0000003', 'Muestra de alimentos procesados', 'Microbiologia', '2024/diciembre/ALB-003.pdf', 'Elemento 3', 'analizada', '2024-12-03', 'Muestra enviada por cliente Alimentos Huerta, S.A.', 2, 1),
    ('ALB0000004', 'Muestra de agua residual industrial', 'Quimica', '2024/diciembre/ALB-004.pdf', 'Elemento 4', 'rechazada', '2024-12-04', 'Muestra enviada por cliente Ceramicas del Sureste, S.L.', 2, 3),
    ('ALB0000005', 'Muestra de aire ambiental urbano', 'Fisica', '2024/diciembre/ALB-005.pdf', 'Elemento 5', 'recibida', '2024-12-05', 'Muestra enviada por cliente Plastimur, S.A.', 3, 2),
    ('ALB0000006', 'Muestra de aceite comestible refinado', 'Microbiologia', '2024/diciembre/ALB-006.pdf', 'Elemento 6', 'en_analisis', '2024-12-06', 'Muestra enviada por cliente Agricola Campo Alto, S.L.', 3, 3),
    ('ALB0000007', 'Muestra de cemento hidráulico Portland tipo I-II-V-A-SR-LH-NA-HSR-HPC-MSR-PFA-FLYASH-GGBFAPPLICATIONS', 'Quimica', '2025/diciembre/ALB-007.pdf', 'PARTE-007', 'Elemento 7', 'analizada', 'Muestra enviada por cliente Metalurgica Guadalentin, S.A.', 4, 1),
    ('ALB0000008', 'Muestra de productos lácteos pasteurizados', 'Fisica', '2024/diciembre/ALB-008.pdf', 'Elemento 8', 'rechazada', '2024-12-08', 'Muestra enviada por cliente Conservas La Huerta, S.L.', 4, 2),
    ('ALB0000009', 'Muestra de envases plásticos reciclados', 'Microbiologia', '2024/diciembre/ALB-009.pdf', 'Elemento 9', 'recibida', '2024-12-09', 'Muestra enviada por cliente Envases Mediterraneo, S.A.', 5, 3),
    ('ALB0000010', 'Muestra de suelos agrícolas tratados con fertilizantes orgánicos y químicos para evaluar la calidad del suelo y su capacidad de retención de nutrientes y agua, así como la presencia de contaminantes y metales pesados que puedan afectar la salud de los cultivos y la seguridad alimentaria en general', 'Quimica', '2024/diciembre/ALB-010.pdf', 'Elemento 10', 'en_analisis', '2024-12-10', 'Muestra enviada por cliente Bioanalisis Sureste, S.L.', 5, 1),
    ('ALB0000011', 'Muestra de productos lácteos pasteurizados', 'Fisica', '2026/diciembre/ALB-011.pdf', 'Elemento11', 'rechazada', '2026-12-11', 'Muestra enviada por cliente Conservas La Huerta, S.L.', 4, 2),
    ('ALB0000012', 'Muestra de envases plásticos reciclados', 'Microbiologia', '2024/diciembre/ALB-012.pdf', 'Elemento 12', 'recibida', '2024-12-12', 'Muestra enviada por cliente Envases Mediterraneo, S.A.', 5, 3),
    ('ALB0000013', 'Muestra de suelos agrícolas tratados con fertilizantes orgánicos y químicos para evaluar la calidad del suelo y su capacidad de retención de nutrientes y agua, así como la presencia de contaminantes y metales pesados que puedan afectar la salud de los cultivos y la seguridad alimentaria en general', 'Quimica', '2024/diciembre/ALB-013.pdf', 'Elemento 13', 'en_analisis', '2024-12-13', 'Muestra enviada por cliente Bioanalisis Sureste, S.L.', 5, 1),
    ('ALB0000014', 'Muestra de productos lácteos pasteurizados', 'Fisica', '2026/diciembre/ALB-014.pdf', 'Elemento 14', 'rechazada', '2026-12-14', 'Muestra enviada por cliente Conservas La Huerta, S.L.', 4, 2),   
    ('ALB0000015', 'Muestra de envases plásticos reciclados', 'Microbiologia', '2024/diciembre/ALB-015.pdf', 'Elemento 15', 'recibida', '2024-12-15', 'Muestra enviada por cliente Envases Mediterraneo, S.A.', 5, 3),
    ('ALB0000016', 'Muestra de suelos agrícolas tratados con fertilizantes orgánicos y químicos para evaluar la calidad del suelo y su capacidad de retención de nutrientes y agua, así como la presencia de contaminantes y metales pesados que puedan afectar la salud de los cultivos y la seguridad alimentaria en general', 'Quimica', '2024/diciembre/ALB-016.pdf', 'Elemento 16', 'en_analisis', '2024-12-16', 'Muestra enviada por cliente Bioanalisis Sureste, S.L.', 5, 1),
    ('ALB0000017', 'Muestra de productos launderizados', 'Fisica', '2026/diciembre/ALB-017.pdf', 'Elemento 17', 'rechazada', '2026-12-17', 'Muestra enviada por cliente Conservas La Huerta, S.L.', 4, 2),
    ('ALB0000018', 'Muestra de envases plásticos reciclados', 'Microbiologia', '2024/diciembre/ALB-018.pdf', 'Elemento 18', 'recibida', '2024-12-18', 'Muestra enviada por cliente Envases Mediterraneo, S.A.', 5, 3),
    ('ALB0000019', 'Muestra de suelos agrícolas tratados con fertilizantes orgánicos y químicos para evaluar la calidad del suelo y su capacidad de retención de nutrientes y agua, así como la presencia de contaminantes y metales pesados que puedan afectar la salud de los cultivos y la seguridad alimentaria en general', 'Quimica', '2024/diciembre/ALB-019.pdf', 'Elemento 19', 'en_analisis', '2024-12-19', 'Muestra enviada por cliente Bioanalisis Sureste, S.L.', 5, 1),
    ('ALB0000020', 'Muestra de productos lácteos pasteurizados', 'Fisica', '2026/diciembre/ALB-020.pdf', 'Elemento 20', 'rechazada', '2026-12-20', 'Muestra enviada por cliente Conservas La Huerta, S.L.', 4, 2);





















--              tabla ensayos - tests


CREATE TABLE tests (
	id INT UNSIGNED AUTO_INCREMENT,
	name VARCHAR(120) NOT NULL UNIQUE,
	description VARCHAR(255),
	result_unit VARCHAR(30) NOT NULL,
	lower_limit DECIMAL(12, 4),
	upper_limit DECIMAL(12, 4),
	is_active BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id)
) ENGINE = InnoDB;
INSERT INTO tests (name, description, result_unit, lower_limit, upper_limit)
VALUES
	('Conductividad', 'Medicion de la conductividad electrica', 'uS/cm', 0.0000, 1500.0000),
	('Turbidez', 'Medicion de la turbidez del agua', 'NTU', 0.0000, 5.0000),
	('Dureza', 'Medicion de la dureza total', 'mg/L', 0.0000, 500.0000),
	('Cloruros', 'Determinacion de la concentracion de cloruros', 'mg/L', 0.0000, 250.0000),
	('Nitratos', 'Determinacion de la concentracion de nitratos', 'mg/L', 0.0000, 50.0000),
	('Sulfatos', 'Determinacion de la concentracion de sulfatos', 'mg/L', 0.0000, 250.0000),
	('Hierro', 'Determinacion de hierro disuelto', 'mg/L', 0.0000, 0.2000),
	('Plomo', 'Determinacion de plomo', 'mg/L', 0.0000, 0.0100),
	('Coliformes', 'Recuento de bacterias coliformes', 'UFC/100mL', 0.0000, 0.0000),
	('Materia organica', 'Determinacion de materia organica', 'mg/L', 0.0000, 10.0000),
	('Humedad', 'Determinacion del contenido de humedad', '%', 0.0000, 100.0000),
	('Proteina', 'Cuantificacion de proteina en alimento', '%', 0.0000, 100.0000),
	('Cenizas', 'Determinacion de residuo mineral tras calcinacion', '%', 0.0000, 20.0000),
	('Granulometria', 'Porcentaje de material dentro del rango especificado', '%', 0.0000, 100.0000),
	('Densidad', 'Determinacion de densidad aparente', 'g/cm3', 0.5000, 3.0000),
	('Resistencia a traccion', 'Ensayo mecanico de resistencia a traccion', 'MPa', 0.0000, 1000.0000),
	('Viscosidad', 'Determinacion de viscosidad cinematica', 'mm2/s', 0.0000, 10000.0000),
	('Punto de inflamacion', 'Temperatura minima de inflamacion', 'grados C', 0.0000, 500.0000),
	('Recuento aerobio', 'Recuento de microorganismos aerobios', 'UFC/g', 0.0000, 1000000.0000),
	('pH', 'Medicion de acidez o alcalinidad', 'pH', 0.0000, 14.0000);
















--              tabla clase - class

/*
create table clase (
    id_clase int auto_increment,
    nombre_clase varchar (20),
    primary key(id_clase) 
);
*/
create table class (
    id int auto_increment,
    name varchar (255),
    primary key(id) 
);
insert into class(name)
values
    ("Quimica"),
    ("Fisica"),
    ("Microbiologia"),
    ("Biologia"),
    ("Quimica"),
    ("Fisica"),
    ("Microbiologia"),
    ("Biologia"),
    ("Quimica"),
    ("Fisica"),
    ("Microbiologia");














--              tabla clase_ensayo - class_tests
-- Esta tabla hace una relacción muchos a muchos de class y tests, ya que una clase puede tener muchos ensayos y un ensayo puede pertenecer a muchas clases.


/*
create table clase_ensayo(
    id_clase int,
    id_ensayo int,
    primary key(id_clase,id_ensayo)
);
*/
create table class_tests (
    id int auto_increment,
    id_class int not null,
    id_test int not null,
    primary key(id)
);
insert into class_tests (id_class, id_test)
values
    (1, 1),
    (2, 2),
    (3, 3),
    (4, 4),
    (5, 5),
    (6, 6),
    (7, 7),
    (8, 8),
    (9, 9),
    (10, 10);

























--              tabla archivos - files

-- CREATE TABLE files (
-- 	id INT AUTO_INCREMENT,
-- 	act_id INT UNSIGNED NOT NULL,
-- 	file_name VARCHAR(255) NOT NULL,
-- 	file_path VARCHAR(500) NOT NULL,
-- 	mime_type VARCHAR(100) NOT NULL,
-- 	size_bytes BIGINT NOT NULL,
-- 	uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     primary key(id)
-- ) ENGINE = InnoDB;
-- 
-- INSERT INTO files (id, file_name, file_path, mime_type, size_bytes)
-- VALUES
-- 	(1, 'acta-2026-0001.pdf', '/archivos/actas/2026/acta-2026-0001.pdf', 'application/pdf', 245760),
-- 	(2, 'acta-2026-0002.pdf', '/archivos/actas/2026/acta-2026-0002.pdf', 'application/pdf', 251904),
-- 	(3, 'informe-ph-2026-0003.pdf', '/archivos/resultados/2026/informe-ph-2026-0003.pdf', 'application/pdf', 198656),
-- 	(4, 'fotografia-muestra-0004.jpg', '/archivos/muestras/2026/fotografia-muestra-0004.jpg', 'image/jpeg', 524288),
-- 	(5, 'cadena-custodia-0005.pdf', '/archivos/custodia/2026/cadena-custodia-0005.pdf', 'application/pdf', 176128),
-- 	(6, 'ficha-tecnica-0006.docx', '/archivos/fichas/2026/ficha-tecnica-0006.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 98304),
-- 	(7, 'resultados-ensayo-0007.xlsx', '/archivos/resultados/2026/resultados-ensayo-0007.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 131072),
-- 	(8, 'certificado-analisis-0008.pdf', '/archivos/certificados/2026/certificado-analisis-0008.pdf', 'application/pdf', 212992),
-- 	(9, 'etiqueta-muestra-0009.png', '/archivos/muestras/2026/etiqueta-muestra-0009.png', 'image/png', 65536),
-- 	(10, 'informe-microbiologia-0010.pdf', '/archivos/resultados/2026/informe-microbiologia-0010.pdf', 'application/pdf', 307200),
-- 	(11, 'acta-2026-0013.pdf', '/archivos/actas/2026/acta-2026-0013.pdf', 'application/pdf', 238592),
-- 	(12, 'cromatograma-aceite-0014.pdf', '/archivos/resultados/2026/cromatograma-aceite-0014.pdf', 'application/pdf', 318464),
-- 	(13, 'hoja-analitica-mosto-0015.pdf', '/archivos/resultados/2026/hoja-analitica-mosto-0015.pdf', 'application/pdf', 204800),
-- 	(14, 'orden-rotura-probeta-0016.pdf', '/archivos/ensayos/2026/orden-rotura-probeta-0016.pdf', 'application/pdf', 145408),
-- 	(15, 'resultados-leche-0017.xlsx', '/archivos/resultados/2026/resultados-leche-0017.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 98304),
-- 	(16, 'ficha-granulado-0018.pdf', '/archivos/fichas/2026/ficha-granulado-0018.pdf', 'application/pdf', 176128),
-- 	(17, 'etiqueta-crema-0019.jpg', '/archivos/muestras/2026/etiqueta-crema-0019.jpg', 'image/jpeg', 442368),
-- 	(18, 'curva-granulometrica-0020.pdf', '/archivos/resultados/2026/curva-granulometrica-0020.pdf', 'application/pdf', 229376),
-- 	(19, 'recepcion-fruta-0021.jpg', '/archivos/muestras/2026/recepcion-fruta-0021.jpg', 'image/jpeg', 385024),
-- 	(20, 'cadena-custodia-agua-0022.pdf', '/archivos/custodia/2026/cadena-custodia-agua-0022.pdf', 'application/pdf', 159744);








--              tabla albaranes - delivery_notes

/*
create table albaran(
    numero_albaran varchar(10),
    id_laboratorio int,
    id_clase int,
    sector_albaran varchar(50),
    parte_albaran varchar(20),
    elemento_albaran varchar(20),
    primary key (numero_albaran,id_laboratorio,id_clase)
);
*/
-- create table delivery_notes(
--     id int not null auto_increment,
--     number_note varchar(255) not null unique,
--     sector_note varchar(255) not null,
--     file_note varchar(255) not null,
--     element_note varchar(255),
--     id_laboratory int not null,
--     id_class int not null,
--     primary key (id)
-- );
-- 
-- INSERT INTO delivery_notes
--     (id, number_note, sector_note, file_note, element_note,id_laboratory, id_class)
-- VALUES
--     (1,'ALB0000001', 'Quimica', 'PARTE-001', 'Elemento 1', 1, 1),
--     (2,'ALB0000002', 'Fisica', 'PARTE-002', 'Elemento 2', 1, 2),
--     (3,'ALB0000003', 'Microbiologia', 'PARTE-003', 'Elemento 3', 2, 1),
--     (4,'ALB0000004', 'Quimica', 'PARTE-004', 'Elemento 4', 2, 3),
--     (5,'ALB0000005', 'Fisica', 'PARTE-005', 'Elemento 5', 3, 2),
--     (6,'ALB0000006', 'Microbiologia', 'PARTE-006', 'Elemento 6', 3, 3),
--     (7,'ALB0000007', 'Quimica', 'PARTE-007', 'Elemento 7', 4, 1),
--     (8,'ALB0000008', 'Fisica', 'PARTE-008', 'Elemento 8', 4, 2),
--     (9,'ALB0000009', 'Microbiologia', 'PARTE-009', 'Elemento 9', 5, 3),
--     (10,'ALB0000010', 'Quimica', 'PARTE-010', 'Elemento 10', 5, 1);










--              tabla facturación - invoicing

/*
create table facturacion(
    id_laboratorio int,
    numero_albaran varchar(10),
    fecha date,
    contabilizada enum ("si","no"),
    primary key(id_laboratorio,numero_albaran)
);
*/
create table invoicing(
    id int,
    number_note varchar(255) not null,
    created_at date,
    recorded enum ("yes","no"),
    file varchar(255),
    primary key(id)
);

INSERT INTO invoicing
    (id, number_note, created_at, recorded, file)
VALUES
    (1, 'ALB0000001', '2026-09-01', 'yes', '2026/enero/FACTURA-file1.pdf'),
    (2, 'ALB0000002', '2026-09-02', 'no', '2026/enero/FACTURA-file2.pdf'),
    (3, 'ALB0000003', '2026-09-03', 'yes', '2026/enero/FACTURA-file3.pdf'),
    (4, 'ALB0000004', '2026-09-04', 'no', '2026/enero/FACTURA-file4.pdf'),
    (5, 'ALB0000005', '2026-09-05', 'yes', '2026/enero/FACTURA-file5.pdf'),
    (6, 'ALB0000006', '2026-09-06', 'yes', '2026/enero/FACTURA-file6.pdf'),
    (7, 'ALB0000007', '2026-09-07', 'no', '2026/enero/FACTURA-file7.pdf'),
    (8, 'ALB0000008', '2026-09-08', 'yes', '2026/enero/FACTURA-file8.pdf'),
    (9, 'ALB0000009', '2026-09-09', 'no', '2026/enero/FACTURA-file9.pdf'),
    (10, 'ALB0000010', '2026-09-10', 'yes', '2<PASSWORD>/enero/FACTURA-file1<PASSWORD>');











--              tabla acts - actas

/*
create table acta(
    id_acta int auto_increment,
    numero_albaran varchar(10),
    numero_expediente_acta varchar(9),
    tipo_acta enum ("PM","GR","IC"),
    primary key (id_acta,numero_albaran)
);
*/
-- Si se borra el albarán para la consistencia habría que borrar el acta?
-- constraint `fk_number_note` foreign key(`number_note`) references delivery_notes(`number_note`) ON UPDATE CASCADE ON DELETE CASCADE
create table acts(
    id int not null auto_increment,
    number_note varchar(255) not null,
    number_expedient varchar(9),
    type enum ("PM","GR","IC"),
    file varchar(255),
    primary key (id)
);

INSERT INTO acts (number_note, number_expedient, type, file)
VALUES
    ('ALB0000001', 'EXP000001', 'PM', '2025/diciembre/ACTA-file1.pdf'),
    ('ALB0000002', 'EXP000002', 'GR', '2025/diciembre/ACTA-file2.pdf'),
    ('ALB0000003', 'EXP000003', 'IC', '2025/diciembre/ACTA-file3.pdf'),
    ('ALB0000004', 'EXP000004', 'PM', '2025/diciembre/ACTA-file4.pdf'),
    ('ALB0000005', 'EXP000005', 'GR', '2025/diciembre/ACTA-file5.pdf'),
    ('ALB0000006', 'EXP000006', 'IC', '2025/diciembre/ACTA-file6.pdf'),
    ('ALB0000007', 'EXP000007', 'PM', '2025/diciembre/ACTA-file7.pdf'),
    ('ALB0000008', 'EXP000008', 'GR', '2025/diciembre/ACTA-file8.pdf'),
    ('ALB0000009', 'EXP000009', 'IC', '2025/diciembre/ACTA-file9.pdf'),
    ('ALB0000010', 'EXP000010', 'PM', '2025/diciembre/ACTA-file10.pdf');










--              tabla change_acts - cambio_de_actas

/*
create table cambio_de_actas (
    id_acta_vigente int,
    id_acta_anulada int,
    primary key (id_acta_vigente,id_acta_anulada)
);
*/
create table change_acts (
    id int not null auto_increment,
    id_current_act int not null,
    id_null_act int not null,
    primary key (id)
);
insert into change_acts (id_current_act, id_null_act)
values
    (1, 2),
    (3, 4),
    (5, 6),
    (7, 8),
    (9, 10);









--              tabla numero_ensayos - number_test

/*
create table numero_ensayos(
    id_ensayo int,
    numero_ensayo int,
    nombre_numero_ensayo varchar(5),
    primary key(id_ensayo,numero_ensayo)
);
*/
create table number_test (
    id int auto_increment,
    id_test int not null,
    number_test int not null,
    name_number_test varchar (255),
    primary key(id)
);
insert into number_test (id_test, number_test, name_number_test)
values
    (1, 1, "A"),
    (2, 2, "B"),
    (3, 3, "C"),
    (4, 4, "D"),
    (5, 5, "E"),
    (6, 6, "F"),
    (7, 7, "G"),
    (8, 8, "H"),
    (9, 9, "I"),
    (10, 10, "J");









--              tabla resultado - results

CREATE TABLE results (
	id INT UNSIGNED AUTO_INCREMENT,
	act_id INT UNSIGNED NOT NULL,
	test_id INT UNSIGNED NOT NULL,
	numeric_value DECIMAL(12, 4),
	text_result VARCHAR(255),
	compliant BOOLEAN,
	analysis_date DATE NOT NULL,
	notes VARCHAR(255),
    PRIMARY KEY (id)
) ENGINE = InnoDB;

INSERT INTO results (act_id, test_id, numeric_value, text_result, compliant, analysis_date, notes)
VALUES
    (1, 1, 420.0000, "Ok", TRUE, '2026-09-19', 'Conductividad dentro del limite.'),
    (1, 2, 1.2500, "Ok", TRUE, '2026-09-19', 'Turbidez dentro del limite.'),
    (2, 3, 180.0000, "Ok", TRUE, '2026-09-20', 'Dureza dentro del limite.'),
    (2, 4, 42.0000, "Ok", TRUE, '2026-09-20', 'Cloruros dentro del limite.'),
    (3, 5, 12.5000, "Ok", TRUE, '2026-09-21', 'Nitratos dentro del limite.'),
    (3, 6, 85.0000, "Ok", TRUE, '2026-09-21', 'Sulfatos dentro del limite.'),
    (4, 7, 0.1200, "Ok", TRUE, '2026-09-22', 'Hierro dentro del limite.'),
    (4, 8, 0.0140, "Ok", FALSE, '2026-09-22', 'Plomo por encima del limite.'),
    (5, 9, 0.0000, "Ok", TRUE, '2026-09-23', 'Sin coliformes detectados.'),
    (5, 10, 6.8000, "Ok", TRUE, '2026-09-23', 'Materia organica dentro del limite.'),
    (6, 11, 8.5000, "Ok", TRUE, '2026-09-24', 'Humedad dentro del rango.'),
    (6, 12, 12.4000, "Ok", TRUE, '2026-09-24', 'Proteina dentro del rango.'),
    (7, 13, 3.1000, "Ok", TRUE, '2026-09-25', 'Cenizas dentro del limite.'),
    (7, 14, 88.5000, "Ok", TRUE, '2026-09-25', 'Granulometria dentro del rango.'),
    (8, 15, 2.3500, "Ok", TRUE, '2026-09-26', 'Densidad dentro del rango.'),
    (8, 16, 412.0000, "Ok", TRUE, '2026-09-26', 'Resistencia dentro del limite.'),
    (9, 17, 128.6000, "Ok", TRUE, '2026-09-27', 'Viscosidad dentro del limite.'),
    (9, 18, 78.2000, "Ok", TRUE, '2026-09-27', 'Punto de inflamacion dentro del limite.'),
    (10, 19, 1250.0000, "Ok", TRUE, '2026-09-28', 'Recuento aerobio dentro del limite.'),
    (10, 20, 7.4000, "Ok", TRUE, '2026-09-28', 'pH dentro del rango.');







-- -- alter table albaran add constraint fk_albaran_laboratorio foreign key (id_laboratorio) references laboratorio (id_laboratorio) on update cascade on delete no action;
-- alter table delivery_notes add constraint fk_note_laboratory foreign key (id_laboratory) references laboratory (id) on update cascade on delete no action;
-- -- alter table albaran add constraint fk_albaran_clase foreign key (id_clase) references clase (id_clase) on update cascade on delete no action;
-- alter table delivery_notes add constraint fk_note_class foreign key (id_class) references class (id) on update cascade on delete no action;
-- -- alter table facturacion add constraint fk_facturacion_albaranlab foreign key (id_laboratorio) references albaran (id_laboratorio) on update cascade on delete no action;
-- -- alter table invoicing add constraint fk_invoicing_lab foreign key (id_laboratory) references laboratoy (id) on update cascade on delete no action;
-- -- alter table facturacion add constraint fk_facturacion_albaranalb foreign key (numero_albaran) references albaran (numero_albaran) on update cascade on delete no action;
-- alter table invoicing add constraint fk_invoicing_note foreign key (number_note) references delivery_notes (number_note) on update cascade on delete no action;
-- -- alter table acta add constraint fk_acta_albaran foreign key (numero_albaran) references albaran (numero_albaran) on update cascade on delete no action;
-- alter table acts add constraint fk_act_note foreign key (number_note) references delivery_notes (number_note) on update cascade on delete no action;
-- -- alter table cambio_de_actas add constraint fk_cambio_de_actas_actavig foreign key (id_acta_vigente) references acta (id_acta) on update cascade on delete no action;
-- alter table change_acts add constraint fk_change_acts_act_current foreign key (id_current_act) references acts (id) on update cascade on delete no action;
-- -- alter table cambio_de_actas add constraint fk_cambio_de_actas_actsus foreign key (id_acta_anulada) references acta (id_acta) on update cascade on delete no action;
-- alter table change_acts add constraint fk_change_acts_act_null foreign key (id_null_act) references acts (id) on update cascade on delete no action;
-- -- alter table clase_ensayo add constraint fk_clase_ensayo_clase foreign key (id_clase) references clase (id_clase) on update cascade on delete no action;
-- alter table samples_class add constraint fk_samples_class_class foreign key (id_class) references class (id) on update cascade on delete no action;
-- -- alter table clase_ensayo add constraint fk_clase_ensayo_ensayo foreign key (id_ensayo) references ensayo (id_ensayo) on update cascade on delete no action;
-- alter table samples_class add constraint fk_samples_class_sample foreign key (id_sample) references samples (id) on update cascade on delete no action;
-- -- alter table numero_ensayos add constraint fk_numero_ensayo foreign key (id_ensayo) references ensayo (id_ensayo) on update cascade on delete no action;
-- alter table number_samples add constraint fk_number_samples_sample foreign key (id_sample) references samples (id) on update cascade on delete no action;
-- -- alter table resultado add constraint fk_resultado_albaranlab foreign key (id_laboratorio) references albaran (id_laboratorio) on update cascade on delete no action;
-- alter table results add constraint fk_results_lab foreign key (id_laboratory) references laboratory (id) on update cascade on delete no action;
-- -- alter table resultado add constraint fk_resultado_albaranalb foreign key (numero_albaran) references albaran (numero_albaran) on update cascade on delete no action;
-- alter table results add constraint fk_results_note foreign key (number_note) references delivery_notes (number_note) on update cascade on delete no action;
-- -- alter table resultado add constraint fk_resultado_acta foreign key (id_acta) references acta (id_acta) on update cascade on delete no action;
-- alter table results add constraint fk_results_act foreign key (id_act) references acts (id) on update cascade on delete no action;
-- -- alter table resultado add constraint fk_resultado_numero_ensayosnumnom foreign key (id_ensayo, numero_ensayo) references numero_ensayos (id_ensayo, numero_ensayo) on update cascade on delete no action;
-- alter table results add constraint fk_results_number foreign key (id_number) references number_samples (id) on update cascade on delete no action;


