# Proyecto - Laboratory API

Proporciona el punto de acceso para obtener los datos de la base de datos desde diferentes frontend como aplicaciones de escritorio, web y app móviles.


## ¿ Que es una API ?

Una API es una Interface de Programación de Aplicaciones, es esencialmente un conjunto de reglas que permite que dos aplicaciones se comuniquen entre si.

Por ejemplo, si tienes un sitio web que muestre el clima podrias utilizar la [API de Weather]([https://developers.google.com/maps/documentation/weather/overview?hl=es]).

Esta información se puede ver con programas dedicados para esto como Postman o la extensión para vscode thunderclient.

<img src="../docs/api2.png" width=400px />



## ¿ Que es un endpoint ?

En el contexto de una API un endpoint e un punto final o URL específico al que se puede accede para realizar operaciones.

En nuestro programa los endpoints son: (ver el final del readme)


## ¿ Que son los verbos http ?

Es el tipo de cominucación  que utiliza tu navegador para comunicarse con nuestra API en el servidor, las solicitudes http son:

<b>GET</b>: Se utiliza para solicitar datos de un recusos, esta información viaja en la barra del navegador y es visible, los parámetros y sus valores son https://tu-dominio.com/pagina?variable1=valor1&&varibale2=valor2, etc

<b>POST</b>:Se utiliza para enviar datos al servidor, por ejemplo para crear un nuevo recurso, esta información es invisible y encriptada.

<b>PUT</b>: Se utilizar para reemplazar completamente un recurso en el servidor.

<b>PATCH</b>:Se utiliza para realizar modificaciones parciales.

<b>Delete</b>: Se utiliza para eliminar un recurso en el servidor.

## ¿ Que es SOAP o API REST ?

En los SOAP la iformación viaja como text plano y se formatea en etiquetas XML.
En los API REST (REpresentational State Transfer): la información vija en objetos JSON.

La lirerías de los lenguajes que cosumen estos servicios están preparadas para leer estos formatos.

# Instrucciones de desarrollo
 
1. Instala XAMPP desde aqui: https://www.apachefriends.org/es/index.html, Activa php y mysql

<img src="../docs/api3.png" width="400px" />

2. Pon este proyecto en la ruta "C:\xampp\htdocs"

3. Para poder ver los objetos JSON formateados utiliza la extensión [JSON Beautifier and Editor]([https://chromewebstore.google.com/detail/json-beautifier-and-edito/lpopeocbeepakdnipejhlpcmifheolpl?utm_source=ext_app_menu])en el navegador google chrome.

<img src="../docs/api4.png" width="400px" />

4. Abre workbench, por favor, ve al artículo de https://murciadevs.tipolisto.es/ para saber como trabajar con mysql. crea una nueva conexión al servidor local, XAMPP ya trae un servidor mysql con el usuario root y la contraseña vacía:

<img src="../docs/api5.png" width="400px" />

4. Crea las tablas que aparecen en el archivo schema.sql-charls.
```mysql
create DATABASE lab;
use lab;

create table delivery_notes(
    id_albaran varchar(10),
    id_laboratorio int,
    id_clase int,
    sector_albaran varchar(50),
    parte_albaran varchar(20),
    elemento_albaran varchar(20),
    primary key (id_albaran,id_laboratorio,id_clase)
);

----------

```
5. Descomprime el archivo env.zip (que tiene contraseña) y pon el archivo env.php en la raiz del proyecto.

6. Crea los virtual hosts:

Modifica los archivos:

Si estas en xamp ve a C:\Windows\System32\drivers\etc\hosts y pon el nombre de la web:

```text
    .....................
    #--------------------
    #   virtual hosts
    #--------------------
    127.0.0.1	apilab.es
    .....................

```

Modifica los host virtuales de C:\xampp\apache\conf\extra\httpd-vhosts.conf


```text
    .....................
    <VirtualHost *:80>
        DocumentRoot "C:/xampp/htdocs/lab/api"
        ServerName apilab.es
    </VirtualHost>
    ....................

```

Reinicia XAMPP o los servidores.


10. Los test se correrán con phpunit

11. Los endpoints los podrás ver en:


### Servidor de desarrollo

https://apilab.tipolisto.es



### Servidor local


http://apilab.es
