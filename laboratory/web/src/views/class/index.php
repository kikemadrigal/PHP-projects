<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>class / clases de ensayos</h4>

    <?php

    //echo var_dump($this->param);
    $class=$this->param;
     echo "<table class='table table-striped'>"; 
        echo "<tbody>";
            echo "<tr>";
            echo "<th>Id</th>";
           
            echo "<th>Editar</th>";
            echo "<th>Eliminar</th>";
            echo "<th>Ver</th>";
            echo "</tr>";
            foreach ($class as $key => $value) {
                echo "<tr>";
                echo "<td>" . $value->getId() . "</td>";

                echo "<td><a href='index.php?controller=sample&method=edit&id=0'>Editar</a></td>";
                echo "<td><a href='index.php?controller=sample&method=delete&id=0'>Eliminar</a></td>";
                echo "<td><a href='index.php?controller=sample&method=show&id=0'>Ver</a></td>";
                echo "</tr>";
            }
        echo "</tbody>";
    echo "</table>";

    ?>

<?php include_once __DIR__ .'/../template/document-end.php';?>