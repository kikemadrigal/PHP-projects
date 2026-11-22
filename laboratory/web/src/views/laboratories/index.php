<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>Laboratories / laboratorios</h4>

    <?php
    //echo var_dump($this->param);
    /*
    id int auto_increment,
    name varchar(15),
    address varchar(255),
    sector varchar(255),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    primary key (id)
    */
    $laboratories=$this->param;
    echo "<table class='table table-striped'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Id</th>";
    echo "<th>Nombre</th>";
    echo "<th>address</th>";
    echo "<th>sector</th>";
    echo "<th>created_at</th>";
    echo "<th>Editar</th>";
    echo "<th>Eliminar</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    foreach ($laboratories as $key => $value) {
        echo "<tr>";
        echo "<td>" . $value->getId() . "</td>";
        echo "<td>" . $value->getName() . "</td>";
        echo "<td>" . $value->getAddress() . "</td>";
        echo "<td>" . $value->getSector() . "</td>";
        echo "<td>" . $value->getCreatedAt() . "</td>";
        echo "<td><a href='index.php?controller=laboratory&method=edit&id=" . $value->getId() . "'>Editar</a></td>";
        echo "<td><a href='index.php?controller=laboratory&method=delete&id=" . $value->getId() . "'>Eliminar</a></td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    ?>

<?php include_once __DIR__ .'/../template/document-end.php';?>