create database lab;

use lab;

SET FOREIGN_KEY_CHECKS = 0;

drop table if exists laboratorio ;
drop table if exists albaran ; 
drop table if exists ensayo ; 
drop table if exists clase ; 
drop table if exists clase_ensayo; 
drop table if exists numero_ensayo ;
drop table if exists acta; 
drop table if exists cambio_de_actas;
drop table if exists resultado;
drop table if exists acta_ensayo;
drop table if exists facturacion;
drop table if exists numero_ensayos;

SET FOREIGN_KEY_CHECKS = 1;



create table laboratorio(
id_laboratorio int auto_increment,
nombre_laboratorio varchar(15),
primary key (id_laboratorio)
);
INSERT INTO laboratorio (nombre_laboratorio)
VALUES
    ('Lab Central'),
    ('Lab Quimica'),
    ('Lab Fisica'),
    ('Lab Biologia'),
    ('Lab Clinico'),
    ('Lab Industrial'),
    ('Lab Ambiental'),
    ('Lab Alimentos'),
    ('Lab Micro'),
    ('Lab Materiales');

create table albaran(
numero_albaran varchar(10),
id_laboratorio int,
id_clase int,
sector_albaran varchar(50),
parte_albaran varchar(20),
elemento_albaran varchar(20),
primary key (numero_albaran,id_laboratorio,id_clase)
);
INSERT INTO albaran (numero_albaran, id_laboratorio, id_clase, sector_albaran, parte_albaran, elemento_albaran)
VALUES
    ('ALB0000001', 1, 1, 'sector 1', 'parte 1', 'elemento 1'),
    ('ALB0000002', 1, 2, 'sector 2', 'parte 2', 'elemento 2'),
    ('ALB0000003', 1, 3, 'sector 3', 'parte 3', 'elemento 3'),
    ('ALB0000004', 1, 4, 'sector 4', 'parte 4', 'elemento 4'),
    ('ALB0000005', 1, 5, 'sector 5', 'parte 5', 'elemento 5'),
    ('ALB0000006', 1, 6, 'sector 6', 'parte 6', 'elemento 6'),
    ('ALB0000007', 1, 7, 'sector 7', 'parte 7', 'elemento 7'),
    ('ALB0000008', 1, 8, 'sector 8', 'parte 8', 'elemento 8'),
    ('ALB0000009', 1, 9, 'sector 9', 'parte 9', 'elemento 9'),
    ('ALB0000010', 1, 10, 'sector 10', 'parte 10', 'elemento 10');

create table facturacion(
id_laboratorio int,
numero_albaran varchar(10),
fecha date,
contabilizada enum ("si","no"),
primary key(id_laboratorio,numero_albaran)
);
INSERT INTO facturacion
    (id_laboratorio, numero_albaran, fecha, contabilizada)
VALUES
    (1, 'ALB0000001', '2026-09-01', 'yes'),
    (2, 'ALB0000002', '2026-09-02', 'no'),
    (3, 'ALB0000003', '2026-09-03', 'yes'),
    (4, 'ALB0000004', '2026-09-04', 'no'),
    (5, 'ALB0000005', '2026-09-05', 'yes'),
    (6, 'ALB0000006', '2026-09-06', 'yes'),
    (7, 'ALB0000007', '2026-09-07', 'no'),
    (8, 'ALB0000008', '2026-09-08', 'yes'),
    (9, 'ALB0000009', '2026-09-09', 'no'),
    (10, 'ALB0000010', '2026-09-10', 'yes');

create table acta(
id_acta int auto_increment,
numero_albaran varchar(10),
numero_expediente_acta varchar(9),
tipo_acta enum ("PM","GR","IC"),
primary key (id_acta,numero_albaran)
);
INSERT INTO acta (numero_albaran, numero_expediente_acta, tipo_acta)
VALUES
    ('ALB0000001', 'EXP000001', 'PM'),
    ('ALB0000002', 'EXP000002', 'GR'),
    ('ALB0000003', 'EXP000003', 'IC'),
    ('ALB0000004', 'EXP000004', 'PM'),
    ('ALB0000005', 'EXP000005', 'GR'),
    ('ALB0000006', 'EXP000006', 'IC'),
    ('ALB0000007', 'EXP000007', 'PM'),
    ('ALB0000008', 'EXP000008', 'GR'),
    ('ALB0000009', 'EXP000009', 'IC'),
    ('ALB0000010', 'EXP000010', 'PM');

create table cambio_de_actas (
id_acta_vigente int,
id_acta_anulada int,
primary key (id_acta_vigente,id_acta_anulada)
);
INSERT INTO cambio_de_actas (id_acta_vigente, id_acta_anulada)
VALUES
    (1, 2),
    (3, 4),
    (5, 6),
    (7, 8),
    (9, 10);

create table clase (
id_clase int auto_increment,
nombre_clase varchar (20),
primary key(id_clase) 
);
INSERT INTO clase (nombre_clase)
VALUES
    ('Clase 1'),
    ('Clase 2'),
    ('Clase 3'),
    ('Clase 4'),
    ('Clase 5'),
    ('Clase 6'),
    ('Clase 7'),
    ('Clase 8'),
    ('Clase 9'),
    ('Clase 10');

create table ensayo(
id_ensayo int,
nombre_ensayo varchar(20),
primary key (id_ensayo)
);
INSERT INTO ensayo (id_ensayo,nombre_ensayo)
VALUES
    (1, 'Ensayo 1'),
    (2, 'Ensayo 2'),
    (3, 'Ensayo 3'),
    (4, 'Ensayo 4'),
    (5, 'Ensayo 5'),
    (6, 'Ensayo 6'),
    (7, 'Ensayo 7'),
    (8, 'Ensayo 8'),
    (9, 'Ensayo 9'),
    (10, 'Ensayo 10');

create table clase_ensayo(
id_clase int,
id_ensayo int,
primary key(id_clase,id_ensayo)
);
INSERT INTO clase_ensayo (id_clase,id_ensayo)
VALUES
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

create table numero_ensayos(
id_ensayo int,
numero_ensayo int,
nombre_numero_ensayo varchar(5),
primary key(id_ensayo,numero_ensayo)
);
INSERT INTO numero_ensayos (id_ensayo,numero_ensayo,nombre_numero_ensayo)
VALUES
    (1, 1, 'A'),
    (2, 2, 'B'),
    (3, 3, 'C'),
    (4, 4, 'D'),
    (5, 5, 'E'),
    (6, 6, 'F'),
    (7, 7, 'G'),
    (8, 8, 'H'),
    (9, 9, 'I'),
    (10, 10, 'J');

create table resultado(
id_laboratorio int,
numero_albaran varchar(10),
id_acta int,
id_ensayo int,
ensayo_resultado varchar (5),
numero_ensayo int, 
primary key(id_laboratorio,numero_albaran,id_acta,id_ensayo,numero_ensayo)
);
insert into resultado (id_laboratorio,numero_albaran,id_acta,id_ensayo,ensayo_resultado,numero_ensayo)
values
    (1, 'ALB0000001', 1, 1, 'A', 1),
    (2, 'ALB0000002', 2, 2, 'B', 2),
    (3, 'ALB0000003', 3, 3, 'C', 3),
    (4, 'ALB0000004', 4, 4, 'D', 4),
    (5, 'ALB0000005', 5, 5, 'E', 5),
    (6, 'ALB0000006', 6, 6, 'F', 6),
    (7, 'ALB0000007', 7, 7, 'G', 7),
    (8, 'ALB0000008', 8, 8, 'H', 8),
    (9, 'ALB0000009', 9, 9, 'I', 9);


alter table albaran add constraint fk_albaran_laboratorio foreign key (id_laboratorio) references laboratorio (id_laboratorio) on update cascade on delete no action;

alter table albaran add constraint fk_albaran_clase foreign key (id_clase) references clase (id_clase) on update cascade on delete no action;

alter table facturacion add constraint fk_facturacion_albaranlab foreign key (id_laboratorio) references albaran (id_laboratorio) on update cascade on delete no action;

alter table facturacion add constraint fk_facturacion_albaranalb foreign key (numero_albaran) references albaran (numero_albaran) on update cascade on delete no action;

alter table acta add constraint fk_acta_albaran foreign key (numero_albaran) references albaran (numero_albaran) on update cascade on delete no action;

alter table cambio_de_actas add constraint fk_cambio_de_actas_actavig foreign key (id_acta_vigente) references acta (id_acta) on update cascade on delete no action;

alter table cambio_de_actas add constraint fk_cambio_de_actas_actsus foreign key (id_acta_anulada) references acta (id_acta) on update cascade on delete no action;

alter table clase_ensayo add constraint fk_clase_ensayo_clase foreign key (id_clase) references clase (id_clase) on update cascade on delete no action;

alter table clase_ensayo add constraint fk_clase_ensayo_ensayo foreign key (id_ensayo) references ensayo (id_ensayo) on update cascade on delete no action;

alter table numero_ensayos add constraint fk_numero_ensayo foreign key (id_ensayo) references ensayo (id_ensayo) on update cascade on delete no action;

alter table resultado add constraint fk_resultado_albaranlab foreign key (id_laboratorio) references albaran (id_laboratorio) on update cascade on delete no action;

alter table resultado add constraint fk_resultado_albaranalb foreign key (numero_albaran) references albaran (numero_albaran) on update cascade on delete no action;

alter table resultado add constraint fk_resultado_acta foreign key (id_acta) references acta (id_acta) on update cascade on delete no action;

alter table resultado add constraint fk_resultado_numero_ensayosnumnom foreign key (id_ensayo, numero_ensayo) references numero_ensayos (id_ensayo, numero_ensayo) on update cascade on delete no action;



 