# Proyecto: Lab-TL

Lab-TL es un programa para gestionar las muestras que se le dan a los laboratorios cuidando especialmente los documentos generados en el proceso como los alabranes, actas y facturas.

El proyecto se compone de una web API y de una aplicación de escritorio que le hace consultas a la API.

github: https://github.com/Murciadevs/Lab-TL


# Intrucciones de desarrollo


## Backend

[Ve al readme de la carpeta api.]([https://github.com/Murciadevs/Lab-TL/tree/main/api#readme]): https://github.com/Murciadevs/Lab-TL/tree/main/api#readme

https://apilab.tipolisto.es


<img src="docs/api1.png" width="400px" />

## Front web

[Ve al readme de la carpeta api.]([https://github.com/Murciadevs/Lab-TL/blob/main/web/readme.md]) https://github.com/Murciadevs/Lab-TL/blob/main/web/readme.md


https://lab.tipolisto.es/

<img src="docs/web1.png" width="400px" />

## Front desktop

[Ve al readme de la carpeta api.]([https://github.com/Murciadevs/Lab-TL/blob/main/desktop/readme.md]) https://github.com/Murciadevs/Lab-TL/blob/main/desktop/readme.md


<img src="docs/desktop1.png" width="400px" />

### Uso 

Los datos se guardan en un sistema gestor de bases de datos de tipo MySQL


# Prompts SDD

Constitución:

```text
    Vamos a crear la constitución de un proyecto nuevo: una web API en PHP 8 para
    un sistema de gestión de actas de laboratorio.
    Esta web API irá en la carpeta @backend.

    Proponme un docs/constitution.md con 6 principios innegociables, cortos y
    verificables, que cubran: simplicidad del stack, relación entre spec y código,
    separación entre lógica e interfaz, política de tests, persistencia de datos
    e idioma del código y los mensajes. Máximo 15 líneas. Espera mi aprobación.
```

Planificación

```text
    En el archivo @file:schema.sql  crea la estructura de una base de datos con sus tablas para un sistema de gestión de actas de laboratorio, me gusstaria incluir una tabla de facturas, una factura puede tener varias actas, también me gustaría incluir la tabla archivos, añade al final unos isnerts de ejemplo para cada una de las tablas, utiliza el lenguaje mysql.
```



```text
    dentro de la carpeta @sym:## Backend  crea una web API para el sistema de gestión de actas de laboratio, utiliza compoiser, PDO y la liberería phpunit

```

```text
créame una interface gráfica con tkinter para un sistema de gestión de actas de laboratorio, en la parte de arriba debe de aparecer los botones de ir a laborarorio, albaranes, actas, emsayos, clientes y facturación
```
```text
@file:.htaccess ¿ Porqué en local no tengo que escribir el la barra de direcciones del navegador el index y me funciona al escribir http://lab.es/api/deliveryNote y en el servidor de producción tengo que escribir el index: https://lab.tipolisto.es/index/deliveryNote ?
```