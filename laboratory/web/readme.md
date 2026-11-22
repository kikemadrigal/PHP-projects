# Proyecto - Laboratory web

Accede a  tarvés de https://lab.tipolisto.es/

El proceso de muestras de laboratorio se divide en tres fases principales: preanalítica, analítica y posanalítica.
Fases del Proceso de Laboratorio
1. Fase Preanalítica (Preparación y Recogida)
• Preparación del paciente: Incluye indicaciones como el ayuno (generalmente de 8 a 12 horas para sangre) o la recolección adecuada de orina y heces.
• Toma de muestra: Extracción del espécimen biológico (sangre, orina, tejido) realizada por personal capacitado bajo estrictas normas de higiene y rotulación.
• Transporte y recepción: Envío de la muestra al Laboratorio Clínico manteniendo la temperatura y seguridad adecuadas, seguido por el registro y verificación de los datos del paciente.
2. Fase Analítica (Análisis)
• Procesamiento: Análisis de la muestra en los equipos automatizados o mediante técnicas manuales y microscópicas.
• Control de calidad: Verificación técnica de que los equipos funcionan correctamente y los valores obtenidos son confiables.
3. Fase Posanalítica (Resultados)
• Validación: Revisión e interpretación de los datos por parte del especialista o profesional responsable.
• Informe y entrega: Emisión del reporte final con los resultados para que el médico cursan pueda interpretarlos y dar un diagnóstico.
Para darte información más específica, dime:


# Instrucciones 


1. modificas los archivos:

Si estas en xamp ve a C:\Windows\System32\drivers\etc\hosts y pon el nombre de la web:

..............

```text

    #--------------------
    #   virtual hosts
    #--------------------
    127.0.0.1	lab.es

```
..............


Modifica los host virtuales de C:\xampp\apache\conf\extra\httpd-vhosts.conf

..............

```text

    <VirtualHost *:80>
        DocumentRoot "C:/xampp/htdocs/lab/web"
        ServerName lab.es
    </VirtualHost>

```
..............

Reinicia XAMPP o los servidores.

Puedes escribir en el navegador:

http://lab.es/api/deliveryNote

2. Instala XAMPP desde aqui: https://www.apachefriends.org/es/index.html, Activa php y mysql

<img src="../docs/api3.png" width="400px" />

3. Pon este proyecto en la ruta "C:\xampp\htdocs"

4. Descomprime el archivo env.zip (que tiene contraseña) y pon el archivo env.php en la raiz del proyecto o termina de rellenar los datos que salen en env-example.php y renómbralo a env.php.

5. Crea la base de datos "lab" y crea las tablas con el archivo schema.sql.

6. Instala comoposer: https://getcomposer.org/

7. Ejecuta la instrucción "composer install" para instalar las librerías y dependencias.

8. Para comunicarte con tu servidor "no local" utiliza la extensión ftp-sync-example.json y rellenao las variables que faltan.