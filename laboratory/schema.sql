CREATE DATABASE IF NOT EXISTS limstl
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_unicode_ci;

USE limstl;

CREATE TABLE clients (
	client_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(150) NOT NULL,
	identification_number VARCHAR(30) NOT NULL UNIQUE,
	email VARCHAR(150),
	phone VARCHAR(30),
	address VARCHAR(255),
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE delivery_notes (
	delivery_note_number VARCHAR(10) NOT NULL,
	laboratory_id INT NOT NULL,
	class_id INT NOT NULL,
	sector VARCHAR(50) NOT NULL,
	part VARCHAR(20) NOT NULL,
	element VARCHAR(20),
	PRIMARY KEY (delivery_note_number, laboratory_id, class_id)
) ENGINE = InnoDB;

CREATE TABLE users (
	user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL,
	email VARCHAR(150) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role ENUM('administrador', 'tecnico', 'revisor') NOT NULL DEFAULT 'tecnico',
	is_active BOOLEAN NOT NULL DEFAULT TRUE,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE test_types (
	test_type_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL UNIQUE,
	description VARCHAR(255),
	result_unit VARCHAR(30) NOT NULL,
	lower_limit DECIMAL(12, 4),
	upper_limit DECIMAL(12, 4),
	is_active BOOLEAN NOT NULL DEFAULT TRUE,
	CONSTRAINT chk_test_types_limits
		CHECK (lower_limit IS NULL OR upper_limit IS NULL OR lower_limit <= upper_limit)
) ENGINE = InnoDB;

CREATE TABLE samples (
	sample_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	sample_code VARCHAR(40) NOT NULL UNIQUE,
	client_id INT UNSIGNED NOT NULL,
	description VARCHAR(255) NOT NULL,
	received_date DATE NOT NULL,
	sampling_date DATE,
	status ENUM('recibida', 'en_analisis', 'analizada', 'rechazada') NOT NULL DEFAULT 'recibida',
	notes TEXT,
	CONSTRAINT fk_samples_clients
		FOREIGN KEY (client_id) REFERENCES clients (client_id),
	CONSTRAINT chk_samples_dates
		CHECK (sampling_date IS NULL OR sampling_date <= received_date)
) ENGINE = InnoDB;

CREATE TABLE invoices (
	invoice_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	invoice_number VARCHAR(40) NOT NULL UNIQUE,
	client_id INT UNSIGNED NOT NULL,
	issue_date DATE NOT NULL,
	status ENUM('pendiente', 'emitida', 'pagada', 'anulada') NOT NULL DEFAULT 'pendiente',
	taxable_amount DECIMAL(12, 2) NOT NULL,
	tax_amount DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
	total DECIMAL(12, 2) NOT NULL,
	notes VARCHAR(255),
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_invoices_clients
		FOREIGN KEY (client_id) REFERENCES clients (client_id),
	CONSTRAINT chk_invoices_amounts
		CHECK (taxable_amount >= 0 AND tax_amount >= 0 AND total = taxable_amount + tax_amount)
) ENGINE = InnoDB;

CREATE TABLE acts (
	act_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	act_number VARCHAR(40) NOT NULL UNIQUE,
	sample_id INT UNSIGNED NOT NULL,
	responsible_user_id INT UNSIGNED NOT NULL,
	invoice_id INT UNSIGNED,
	issue_date DATE,
	status ENUM('borrador', 'en_revision', 'aprobada', 'anulada') NOT NULL DEFAULT 'borrador',
	notes TEXT,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_acts_samples
		FOREIGN KEY (sample_id) REFERENCES samples (sample_id),
	CONSTRAINT fk_acts_users
		FOREIGN KEY (responsible_user_id) REFERENCES users (user_id),
	CONSTRAINT fk_acts_invoices
		FOREIGN KEY (invoice_id) REFERENCES invoices (invoice_id),
	CONSTRAINT chk_acts_issue_date
		CHECK (issue_date IS NULL OR issue_date >= '2000-01-01')
) ENGINE = InnoDB;

CREATE TABLE files (
	file_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	act_id INT UNSIGNED NOT NULL,
	file_name VARCHAR(255) NOT NULL,
	file_path VARCHAR(500) NOT NULL,
	mime_type VARCHAR(100) NOT NULL,
	size_bytes BIGINT UNSIGNED NOT NULL,
	uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_files_acts
		FOREIGN KEY (act_id) REFERENCES acts (act_id) ON DELETE CASCADE,
	CONSTRAINT chk_files_size
		CHECK (size_bytes > 0)
) ENGINE = InnoDB;

CREATE TABLE results (
	result_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	act_id INT UNSIGNED NOT NULL,
	test_type_id INT UNSIGNED NOT NULL,
	numeric_value DECIMAL(12, 4),
	text_result VARCHAR(255),
	compliant BOOLEAN,
	analysis_date DATE NOT NULL,
	notes VARCHAR(255),
	CONSTRAINT fk_results_acts
		FOREIGN KEY (act_id) REFERENCES acts (act_id) ON DELETE CASCADE,
	CONSTRAINT fk_results_test_types
		FOREIGN KEY (test_type_id) REFERENCES test_types (test_type_id),
	CONSTRAINT uq_results_act_test_type
		UNIQUE (act_id, test_type_id),
	CONSTRAINT chk_results_value
		CHECK (numeric_value IS NOT NULL OR text_result IS NOT NULL)
) ENGINE = InnoDB;



INSERT INTO clients (name, identification_number, email, phone, address)
VALUES
	('Aguas del Levante, S.A.', 'B20000001', 'contacto@aguaslevante.es', '968000001', 'Avenida Murcia 21, Murcia'),
	('Quimicos Segura, S.L.', 'B20000002', 'laboratorio@quimicossegura.es', '968000002', 'Calle Rio Segura 8, Murcia'),
	('Alimentos Huerta, S.A.', 'B20000003', 'calidad@alimentosh.com', '968000003', 'Camino de la Huerta 14, Murcia'),
	('Ceramicas del Sureste, S.L.', 'B20000004', 'produccion@ceramicassureste.es', '968000004', 'Poligono Industrial Oeste 4, Alcantarilla'),
	('Plastimur, S.A.', 'B20000005', 'calidad@plastimur.es', '968000005', 'Calle Molinos 17, Molina de Segura'),
	('Agricola Campo Alto, S.L.', 'B20000006', 'tecnico@campoalto.es', '968000006', 'Finca Campo Alto, Lorca'),
	('Metalurgica Guadalentin, S.A.', 'B20000007', 'calidad@metalurgicaguadalentin.es', '968000007', 'Avenida del Metal 3, Lorca'),
	('Conservas La Huerta, S.L.', 'B20000008', 'calidad@conservaslahuerta.es', '968000008', 'Calle Conservas 12, Molina de Segura'),
	('Envases Mediterraneo, S.A.', 'B20000009', 'laboratorio@envasesmed.es', '968000009', 'Calle del Embalaje 6, Murcia'),
	('Bioanalisis Sureste, S.L.', 'B20000010', 'info@bioanalisis.es', '968000010', 'Calle Ciencia 5, Murcia'),
	('Laboratorios Costa Calida, S.L.', 'B20000011', 'calidad@costacalida.es', '968000011', 'Avenida de la Ciencia 18, Murcia'),
	('Aceites Sierra Espuna, S.C.', 'F20000012', 'laboratorio@aceitessierra.es', '968000012', 'Camino del Olivar 7, Totana'),
	('Bodegas Valle del Ricote, S.L.', 'B20000013', 'tecnica@valledelricote.es', '968000013', 'Calle de la Bodega 4, Blanca'),
	('Hormigones del Noroeste, S.A.', 'A20000014', 'control@horminoroeste.es', '968000014', 'Poligono Industrial 12, Caravaca'),
	('Lacteos Campo de Cartagena, S.L.', 'B20000015', 'calidad@lacteoscartagena.es', '968000015', 'Carretera de Fuente Alamo 22, Cartagena'),
	('Reciclados Vega Media, S.L.', 'B20000016', 'analisis@recicladosvega.es', '968000016', 'Camino de los Talleres 9, Alguazas'),
	('Cosmetica del Mediterraneo, S.L.', 'B20000017', 'calidad@cosmeticamediterraneo.es', '968000017', 'Calle del Laboratorio 15, Murcia'),
	('Canteras del Altiplano, S.A.', 'A20000018', 'tecnico@canterasaltiplano.es', '968000018', 'Carretera de Yecla km 3, Jumilla'),
	('Frutas Selectas del Segura, S.L.', 'B20000019', 'calidad@frutassegura.es', '968000019', 'Avenida de los Exportadores 6, Cieza'),
	('Depuradora Rio Mula, S.A.', 'A20000020', 'muestras@depuradorariomula.es', '968000020', 'Camino de la Estacion 2, Mula');

INSERT INTO delivery_notes (delivery_note_number, laboratory_id, class_id, sector, part, element)
VALUES
	('ALB0000001', 1, 1, 'Quimica', 'PARTE-001', 'Agua potable'),
	('ALB0000002', 2, 2, 'Fisica', 'PARTE-002', 'Granulado plastico'),
	('ALB0000003', 3, 3, 'Microbiologia', 'PARTE-003', 'Producto alimentario'),
	('ALB0000004', 4, 4, 'Ambiental', 'PARTE-004', 'Efluente industrial'),
	('ALB0000005', 5, 5, 'Materiales', 'PARTE-005', 'Probeta hormigon'),
	('ALB0000006', 6, 6, 'Alimentos', 'PARTE-006', 'Leche pasteurizada'),
	('ALB0000007', 1, 2, 'Quimica', 'PARTE-007', 'Agua de proceso'),
	('ALB0000008', 2, 3, 'Fisica', 'PARTE-008', 'Aceite de oliva'),
	('ALB0000009', 3, 4, 'Microbiologia', 'PARTE-009', 'Mosto de uva'),
	('ALB0000010', 4, 5, 'Ambiental', 'PARTE-010', 'Agua depurada'),
	('ALB0000011', 5, 6, 'Materiales', 'PARTE-011', 'Arido calizo'),
	('ALB0000012', 6, 1, 'Alimentos', 'PARTE-012', 'Conserva vegetal'),
	('ALB0000013', 1, 3, 'Quimica', 'PARTE-013', 'Suelo agricola'),
	('ALB0000014', 2, 4, 'Fisica', 'PARTE-014', 'Envase alimentario'),
	('ALB0000015', 3, 5, 'Microbiologia', 'PARTE-015', 'Muestra microbiologica'),
	('ALB0000016', 4, 6, 'Ambiental', 'PARTE-016', 'Agua de laboratorio'),
	('ALB0000017', 5, 1, 'Materiales', 'PARTE-017', 'Granulado reciclado'),
	('ALB0000018', 6, 2, 'Alimentos', 'PARTE-018', 'Naranja fresca'),
	('ALB0000019', 1, 4, 'Quimica', 'PARTE-019', 'Crema hidratante'),
	('ALB0000020', 2, 5, 'Fisica', 'PARTE-020', 'Aceite industrial');

INSERT INTO users (name, email, password_hash, role)
VALUES
	('Luis Martinez', 'luis.martinez@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-02', 'revisor'),
	('Marta Sanchez', 'marta.sanchez@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-03', 'tecnico'),
	('Jorge Navarro', 'jorge.navarro@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-04', 'tecnico'),
	('Elena Ruiz', 'elena.ruiz@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-05', 'revisor'),
	('Pablo Molina', 'pablo.molina@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-06', 'tecnico'),
	('Carmen Torres', 'carmen.torres@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-07', 'tecnico'),
	('Diego Serrano', 'diego.serrano@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-08', 'revisor'),
	('Nuria Lopez', 'nuria.lopez@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-09', 'tecnico'),
	('Raul Castro', 'raul.castro@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-10', 'tecnico'),
	('Sara Moreno', 'sara.moreno@limstl.local', '$2b$12$ejemplo-no-usar-en-produccion-11', 'administrador'),
	('Adrian Fuentes', 'adrian.fuentes@limstl.local', '$2b$12$demo-no-usar-en-produccion-12', 'tecnico'),
	('Beatriz Campos', 'beatriz.campos@limstl.local', '$2b$12$demo-no-usar-en-produccion-13', 'revisor'),
	('Carlos Paredes', 'carlos.paredes@limstl.local', '$2b$12$demo-no-usar-en-produccion-14', 'tecnico'),
	('Daniela Gil', 'daniela.gil@limstl.local', '$2b$12$demo-no-usar-en-produccion-15', 'tecnico'),
	('Esteban Roca', 'esteban.roca@limstl.local', '$2b$12$demo-no-usar-en-produccion-16', 'revisor'),
	('Fatima Belmonte', 'fatima.belmonte@limstl.local', '$2b$12$demo-no-usar-en-produccion-17', 'tecnico'),
	('Gabriel Vera', 'gabriel.vera@limstl.local', '$2b$12$demo-no-usar-en-produccion-18', 'tecnico'),
	('Helena Vidal', 'helena.vidal@limstl.local', '$2b$12$demo-no-usar-en-produccion-19', 'revisor'),
	('Ivan Pastor', 'ivan.pastor@limstl.local', '$2b$12$demo-no-usar-en-produccion-20', 'tecnico'),
	('Julia Mendez', 'julia.mendez@limstl.local', '$2b$12$demo-no-usar-en-produccion-21', 'administrador');

INSERT INTO test_types (name, description, result_unit, lower_limit, upper_limit)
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

INSERT INTO samples (sample_code, client_id, description, received_date, sampling_date, status, notes)
VALUES
	('MUE-2026-0003', 2, 'Agua potable de red', '2026-09-19', '2026-09-18', 'analizada', NULL),
	('MUE-2026-0004', 3, 'Producto alimentario terminado', '2026-09-19', '2026-09-18', 'en_analisis', NULL),
	('MUE-2026-0005', 4, 'Efluente industrial', '2026-09-19', '2026-09-18', 'recibida', NULL),
	('MUE-2026-0006', 5, 'Granulado plastico', '2026-09-20', '2026-09-19', 'analizada', NULL),
	('MUE-2026-0007', 6, 'Suelo agricola', '2026-09-20', '2026-09-19', 'en_analisis', NULL),
	('MUE-2026-0008', 7, 'Aceite industrial', '2026-09-20', '2026-09-19', 'recibida', NULL),
	('MUE-2026-0009', 8, 'Conserva vegetal', '2026-09-20', '2026-09-19', 'analizada', NULL),
	('MUE-2026-0010', 9, 'Envase alimentario', '2026-09-21', '2026-09-20', 'recibida', NULL),
	('MUE-2026-0011', 10, 'Agua de laboratorio', '2026-09-21', '2026-09-20', 'en_analisis', NULL),
	('MUE-2026-0012', 11, 'Muestra microbiologica', '2026-09-21', '2026-09-20', 'recibida', NULL),
	('MUE-2026-0013', 11, 'Agua de proceso de torre de refrigeracion', '2026-09-22', '2026-09-21', 'analizada', 'Muestreo compuesto de turno de manana.'),
	('MUE-2026-0014', 12, 'Aceite de oliva virgen extra a granel', '2026-09-22', '2026-09-21', 'en_analisis', 'Muestra tomada de deposito de almacenamiento.'),
	('MUE-2026-0015', 13, 'Mosto de uva previo a fermentacion', '2026-09-23', '2026-09-22', 'en_analisis', 'Conservar refrigerada hasta finalizar los ensayos.'),
	('MUE-2026-0016', 14, 'Probeta de hormigon de lote H-2609', '2026-09-23', '2026-09-16', 'recibida', 'Probeta curada durante siete dias.'),
	('MUE-2026-0017', 15, 'Leche pasteurizada de linea 2', '2026-09-24', '2026-09-24', 'analizada', 'Envase esteril aportado por el cliente.'),
	('MUE-2026-0018', 16, 'Granulado reciclado de polietileno', '2026-09-24', '2026-09-23', 'en_analisis', 'Lote RV-0926-18.'),
	('MUE-2026-0019', 17, 'Crema hidratante de lote CM-448', '2026-09-25', '2026-09-24', 'recibida', 'Envase cerrado y precintado.'),
	('MUE-2026-0020', 18, 'Arido calizo para fabricacion de mortero', '2026-09-25', '2026-09-24', 'en_analisis', 'Muestra representativa de acopio.'),
	('MUE-2026-0021', 19, 'Naranja fresca de partida exportacion', '2026-09-26', '2026-09-25', 'recibida', 'Muestra tomada de tres cajas del lote.'),
	('MUE-2026-0022', 20, 'Agua depurada de salida de tratamiento', '2026-09-26', '2026-09-25', 'en_analisis', 'Muestreo puntual en punto de vertido.');

INSERT INTO invoices (invoice_number, client_id, issue_date, status, taxable_amount, tax_amount, total, notes)
VALUES
	('FAC-2026-0002', 2, '2026-09-21', 'pagada', 150.00, 31.50, 181.50, 'Servicios de analisis de agua.'),
	('FAC-2026-0003', 3, '2026-09-21', 'pendiente', 275.00, 57.75, 332.75, 'Analisis de producto alimentario.'),
	('FAC-2026-0004', 4, '2026-09-21', 'emitida', 320.00, 67.20, 387.20, 'Control de efluente industrial.'),
	('FAC-2026-0005', 5, '2026-09-21', 'pagada', 180.00, 37.80, 217.80, 'Ensayos sobre material plastico.'),
	('FAC-2026-0006', 6, '2026-09-21', 'pendiente', 225.00, 47.25, 272.25, 'Analisis de suelo agricola.'),
	('FAC-2026-0007', 7, '2026-09-21', 'emitida', 410.00, 86.10, 496.10, 'Control de aceite industrial.'),
	('FAC-2026-0008', 8, '2026-09-21', 'pagada', 195.00, 40.95, 235.95, 'Analisis de conservas.'),
	('FAC-2026-0009', 9, '2026-09-21', 'anulada', 125.00, 26.25, 151.25, 'Factura anulada por duplicidad.'),
	('FAC-2026-0010', 10, '2026-09-21', 'pendiente', 290.00, 60.90, 350.90, 'Ensayos de envase alimentario.'),
	('FAC-2026-0011', 11, '2026-09-21', 'emitida', 360.00, 75.60, 435.60, 'Analisis microbiologico.'),
	('FAC-2026-0012', 11, '2026-09-22', 'pagada', 120.00, 25.20, 145.20, 'Control de agua de proceso.'),
	('FAC-2026-0013', 12, '2026-09-22', 'pendiente', 175.00, 36.75, 211.75, 'Analisis de aceite de oliva.'),
	('FAC-2026-0014', 13, '2026-09-23', 'emitida', 240.00, 50.40, 290.40, 'Control de mosto y parametros de fermentacion.'),
	('FAC-2026-0015', 14, '2026-09-23', 'pendiente', 95.00, 19.95, 114.95, 'Ensayo de resistencia de probeta.'),
	('FAC-2026-0016', 15, '2026-09-24', 'pagada', 310.00, 65.10, 375.10, 'Analisis fisicoquimico de leche.'),
	('FAC-2026-0017', 16, '2026-09-24', 'emitida', 450.00, 94.50, 544.50, 'Caracterizacion de granulado reciclado.'),
	('FAC-2026-0018', 17, '2026-09-25', 'pendiente', 180.00, 37.80, 217.80, 'Ensayos de control de crema hidratante.'),
	('FAC-2026-0019', 18, '2026-09-25', 'emitida', 260.00, 54.60, 314.60, 'Caracterizacion de arido para mortero.'),
	('FAC-2026-0020', 19, '2026-09-26', 'pendiente', 135.00, 28.35, 163.35, 'Control de calidad de fruta fresca.'),
	('FAC-2026-0021', 20, '2026-09-26', 'emitida', 520.00, 109.20, 629.20, 'Analisis de agua depurada y vertido.');

INSERT INTO acts (act_number, sample_id, responsible_user_id, invoice_id, issue_date, status, notes)
VALUES
	('ACT-2026-0003', 3, 2, 2, '2026-09-21', 'aprobada', 'Acta de control de agua potable.'),
	('ACT-2026-0004', 4, 3, 3, NULL, 'en_revision', 'Acta pendiente de revision.'),
	('ACT-2026-0005', 5, 4, 4, NULL, 'borrador', 'Acta en preparacion.'),
	('ACT-2026-0006', 6, 5, 5, '2026-09-21', 'aprobada', 'Acta de control de granulado.'),
	('ACT-2026-0007', 7, 6, 6, NULL, 'en_revision', 'Resultados pendientes de validar.'),
	('ACT-2026-0008', 8, 7, 7, NULL, 'borrador', 'Acta en preparacion.'),
	('ACT-2026-0009', 9, 8, 8, '2026-09-21', 'aprobada', 'Acta de control de conservas.'),
	('ACT-2026-0010', 10, 9, 9, NULL, 'anulada', 'Acta anulada por muestra incorrecta.'),
	('ACT-2026-0011', 11, 10, 10, NULL, 'borrador', 'Acta pendiente de resultados.'),
	('ACT-2026-0012', 12, 11, 11, NULL, 'en_revision', 'Acta pendiente de revision tecnica.'),
	('ACT-2026-0013', 11, 11, 11, '2026-09-24', 'aprobada', 'Resultados conformes para agua de proceso.'),
	('ACT-2026-0014', 12, 12, 12, NULL, 'en_revision', 'Pendiente de revision del perfil de acidos grasos.'),
	('ACT-2026-0015', 13, 13, 13, NULL, 'en_revision', 'Revision tecnica de parametros de mosto.'),
	('ACT-2026-0016', 14, 14, 14, NULL, 'borrador', 'Pendiente de rotura de probeta a compresion.'),
	('ACT-2026-0017', 15, 15, 15, '2026-09-25', 'aprobada', 'Analisis de leche finalizado.'),
	('ACT-2026-0018', 16, 16, 16, NULL, 'en_revision', 'Pendiente de validacion de propiedades mecanicas.'),
	('ACT-2026-0019', 17, 17, 17, NULL, 'borrador', 'Ensayos de estabilidad en curso.'),
	('ACT-2026-0020', 18, 18, 18, NULL, 'en_revision', 'Pendiente de revisar granulometria y densidad.'),
	('ACT-2026-0021', 19, 19, 19, NULL, 'borrador', 'Muestra recibida; ensayos aun no iniciados.'),
	('ACT-2026-0022', 20, 20, 20, NULL, 'en_revision', 'Revision de parametros de vertido.');

INSERT INTO files (act_id, file_name, file_path, mime_type, size_bytes)
VALUES
	(1, 'acta-2026-0001.pdf', '/archivos/actas/2026/acta-2026-0001.pdf', 'application/pdf', 245760),
	(2, 'acta-2026-0002.pdf', '/archivos/actas/2026/acta-2026-0002.pdf', 'application/pdf', 251904),
	(3, 'informe-ph-2026-0003.pdf', '/archivos/resultados/2026/informe-ph-2026-0003.pdf', 'application/pdf', 198656),
	(4, 'fotografia-muestra-0004.jpg', '/archivos/muestras/2026/fotografia-muestra-0004.jpg', 'image/jpeg', 524288),
	(5, 'cadena-custodia-0005.pdf', '/archivos/custodia/2026/cadena-custodia-0005.pdf', 'application/pdf', 176128),
	(6, 'ficha-tecnica-0006.docx', '/archivos/fichas/2026/ficha-tecnica-0006.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 98304),
	(7, 'resultados-ensayo-0007.xlsx', '/archivos/resultados/2026/resultados-ensayo-0007.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 131072),
	(8, 'certificado-analisis-0008.pdf', '/archivos/certificados/2026/certificado-analisis-0008.pdf', 'application/pdf', 212992),
	(9, 'etiqueta-muestra-0009.png', '/archivos/muestras/2026/etiqueta-muestra-0009.png', 'image/png', 65536),
	(10, 'informe-microbiologia-0010.pdf', '/archivos/resultados/2026/informe-microbiologia-0010.pdf', 'application/pdf', 307200),
	(11, 'acta-2026-0013.pdf', '/archivos/actas/2026/acta-2026-0013.pdf', 'application/pdf', 238592),
	(12, 'cromatograma-aceite-0014.pdf', '/archivos/resultados/2026/cromatograma-aceite-0014.pdf', 'application/pdf', 318464),
	(13, 'hoja-analitica-mosto-0015.pdf', '/archivos/resultados/2026/hoja-analitica-mosto-0015.pdf', 'application/pdf', 204800),
	(14, 'orden-rotura-probeta-0016.pdf', '/archivos/ensayos/2026/orden-rotura-probeta-0016.pdf', 'application/pdf', 145408),
	(15, 'resultados-leche-0017.xlsx', '/archivos/resultados/2026/resultados-leche-0017.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 98304),
	(16, 'ficha-granulado-0018.pdf', '/archivos/fichas/2026/ficha-granulado-0018.pdf', 'application/pdf', 176128),
	(17, 'etiqueta-crema-0019.jpg', '/archivos/muestras/2026/etiqueta-crema-0019.jpg', 'image/jpeg', 442368),
	(18, 'curva-granulometrica-0020.pdf', '/archivos/resultados/2026/curva-granulometrica-0020.pdf', 'application/pdf', 229376),
	(19, 'recepcion-fruta-0021.jpg', '/archivos/muestras/2026/recepcion-fruta-0021.jpg', 'image/jpeg', 385024),
	(20, 'cadena-custodia-agua-0022.pdf', '/archivos/custodia/2026/cadena-custodia-agua-0022.pdf', 'application/pdf', 159744);

INSERT INTO results (act_id, test_type_id, numeric_value, compliant, analysis_date, notes)
VALUES
	(3, 2, 420.0000, TRUE, '2026-09-20',''),
	(4, 3, 2.1000, TRUE, '2026-09-20',''),
	(5, 4, 120.0000, TRUE, '2026-09-20',''),
	(6, 5, 18.5000, TRUE, '2026-09-20',''),
	(7, 6, 95.0000, TRUE, '2026-09-20',''),
	(8, 7, 0.0800, TRUE, '2026-09-20',''),
	(9, 8, 0.0040, TRUE, '2026-09-20',''),
	(10, 9, 0.0000, TRUE, '2026-09-21',''),
	(11, 10, 4.5000, TRUE, '2026-09-21',''),
	(12, 1, 800.0000, TRUE, '2026-09-21',''),
	(1, 11, 12.3000, TRUE, '2026-09-20', 'Humedad dentro de especificacion.'),
	(2, 12, 9.1000, TRUE, '2026-09-20', 'Proteina conforme al limite declarado.'),
	(13, 13, 2.4000, TRUE, '2026-09-23', 'Contenido de cenizas conforme.'),
	(14, 14, 98.2000, TRUE, '2026-09-23', 'Fraccion granulometrica dentro del rango.'),
	(15, 15, 1.1200, TRUE, '2026-09-23', 'Densidad aparente conforme.'),
	(16, 16, 31.5000, TRUE, '2026-09-24', 'Resistencia superior al minimo especificado.'),
	(17, 17, 220.0000, TRUE, '2026-09-24', 'Viscosidad dentro del rango de control.'),
	(18, 18, 74.0000, TRUE, '2026-09-24', 'Punto de inflamacion conforme.'),
	(19, 19, 12500.0000, TRUE, '2026-09-25', 'Recuento aerobio expresado en UFC/g.'),
	(20, 20, 7.2000, TRUE, '2026-09-25', 'pH proximo a neutro.');
