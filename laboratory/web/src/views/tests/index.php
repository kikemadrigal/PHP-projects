<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>Tests / Ensayos</h4>

    <?php
    //echo var_dump($this->param);
    $tests=$this->param;
     echo "<table class='table table-striped'>"; 
        echo "<tbody>";
            echo "<tr>";
            echo "<th>Id</th>";
            echo "<th>name</th>";
            echo "<th>description</th>";
            echo "<th>result_unit</th>";
            echo "<th>lower_limit</th>";
            echo "<th>upper_limit</th>";
            echo "<th>is_active</th>";

            echo "<th>Editar</th>";
            echo "<th>Eliminar</th>";
            echo "<th>Ver</th>";
            echo "</tr>";
            foreach ($tests as $key => $value) {
                echo "<tr>";
                echo "<td>" . $value->getId() . "</td>";
                echo "<td>" . $value->getName() . "</td>";
                echo "<td>" . $value->getDescription() . "</td>";
                echo "<td>" . $value->getResult_unit() . "</td>";
                echo "<td>" . $value->getLower_limit() . "</td>";
                echo "<td>" . $value->getUpper_limit() . "</td>";
                echo "<td>" . $value->getIs_active() . "</td>";
                
                echo "<td><a href='index.php?controller=test&method=edit&id=0'>Editar</a></td>";
                echo "<td><a href='index.php?controller=test&method=delete&id=0'>Eliminar</a></td>";
                echo "<td><a href='index.php?controller=test&method=show&id=0'>Ver</a></td>";
                echo "</tr>";
            }
        echo "</tbody>";
    echo "</table>";
    ?>

<?php include_once __DIR__ .'/../template/document-end.php';?>