# Especificacion: delivery_notes

## Objetivo

Incorporar al esquema SQL la tabla legado `delivery_notes` y 20 registros de ejemplo.

## Estructura

- `delivery_note_number`: identificador textual del albaran (`VARCHAR(10)`).
- `laboratory_id`: identificador numerico del laboratorio.
- `class_id`: identificador numerico de la clase.
- `sector`: sector asociado (`VARCHAR(50)`).
- `part`: parte o referencia (`VARCHAR(20)`).
- `element`: elemento asociado (`VARCHAR(20)`).
- Clave primaria compuesta por `delivery_note_number`, `laboratory_id` y `class_id`.

El esquema actual no define tablas `laboratorio` ni `clase`; por ello, esta incorporacion conserva los identificadores del modelo legado sin agregar claves foraneas a tablas inexistentes.

## Datos de ejemplo

Los scripts `schema.sql` y `esquema.sql` insertaran 20 albaranes con numeros unicos y valores validos para las longitudes definidas.

## Fuera de alcance

No se agregan ni modifican tablas de laboratorios, clases, facturacion o actas.