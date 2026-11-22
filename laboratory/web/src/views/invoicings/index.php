<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>invoing / facturas</h4>

    <?php
    /*
    id int,
    number_note varchar(255) not null,
    created_at date,
    recorded enum ("yes","no"),
    file varchar(255),
    primary key(id)
    */
    $invoicings=$this->param;

    echo "<table class='table table-striped'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Id</th>";
    echo "<th>number_note</th>";
    echo "<th>created_at</th>";
    echo "<th>recorded</th>";
    echo "<th>file</th>";
    echo "<th>Editar</th>";
    echo "<th>Eliminar</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    foreach ($invoicings as $key => $value) {
        echo "<tr>";
        echo "<td>" . $value->getId() . "</td>";
        echo "<td>" . $value->getNumber_note() . "</td>";
        echo "<td>" . $value->getCreated_at() . "</td>";
        echo "<td>" . $value->getRecorded() . "</td>";
        echo "<td>" . $value->getFile() . "</td>";
        echo "<td><a href='index.php?controller=invoicings&method=edit&id=" . $value->getId() . "'>Editar</a></td>";
        echo "<td><a href='index.php?controller=invoicings&method=delete&id=" . $value->getId() . "'>Eliminar</a></td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";

    ?>

<?php include_once __DIR__ .'/../template/document-end.php';?>