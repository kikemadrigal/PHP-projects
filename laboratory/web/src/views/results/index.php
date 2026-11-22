<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>Results / Resultados</h4>

    <?php
        $results = $this->param;

        echo "<table class='table table-striped'>";

        echo "<tbody>";
            echo "<tr>";
            echo "<th>Id</th>";
            echo "<th>Id Act</th>";
            echo "<th>Id Test</th>";
            echo "<th>Valor Numerico</th>";
            echo "<th>Resultado Texto</th>";
            echo "<th>Compliant</th>";
            echo "<th>Fecha Analisis</th>";
            echo "<th>Observaciones</th>";
            echo "<th>Editar</th>";
            echo "<th>Eliminar</th>";
            echo "<th>Ver</th>";
            echo "</tr>";
            foreach ($results as $key => $value) {
                echo "<tr>";
                echo "<td>" . $value->getId() . "</td>";
                echo "<td>" . $value->getAct_id() . "</td>";
                echo "<td>" . $value->getTest_id() . "</td>";
                echo "<td>" . $value->getNumeric_value() . "</td>";
                echo "<td>" . $value->getText_result() . "</td>";
                echo "<td>" . $value->getCompliant() . "</td>";
                echo "<td>" . $value->getAnalysis_date() . "</td>";
                echo "<td>" . $value->getNotes() . "</td>";
                echo "<td><a href='index.php?controller=result&method=edit&id=0'>Editar</a></td>";
                echo "<td><a href='index.php?controller=result&method=delete&id=0'>Eliminar</a></td>";
                echo "<td><a href='index.php?controller=result&method=show&id=0'>Ver</a></td>";
                echo "</tr>";
            }
        echo "</tbody>";

        echo "</table>";

    ?>

<?php include_once __DIR__ .'/../template/document-end.php';?>