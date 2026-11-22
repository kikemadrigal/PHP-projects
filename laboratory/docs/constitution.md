# Constitución de LIMS-TL

1. El stack será mínimo: PHP 8, MySQL y dependencias justificadas.
2. Toda funcionalidad deberá definirse en una spec antes de implementarse.
3. El código deberá cumplir la spec y mantenerse sincronizado con ella.
4. La lógica de negocio permanecerá separada de rutas, respuestas y vistas.
5. Cada funcionalidad deberá incluir tests automatizados que pasen antes de integrarse.
6. Los datos persistirán en MySQL mediante consultas parametrizadas y el código y mensajes estarán en español.
