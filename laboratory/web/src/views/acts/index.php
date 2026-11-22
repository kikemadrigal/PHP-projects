<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>Acts / Actas</h4>
    <p>Las actas son los resultados de los ensayos o tests</p>
      <?php
    /*
    id int not null auto_increment,
    number_note varchar(10) not null,
    number_expedient varchar(9),
    type enum ("PM","GR","IC"),
    file varchar(255),
    primary key (id)
    
    */
    //echo var_dump($this->param);
    $acts=$this->param;

     if (isset($acts) && $acts != null) {
         echo "<table class='table table-striped'>"; 
        echo "<tbody>";
            echo "<tr>";
            echo "<th>Id</th>";
            echo "<th>number_note</th>";
            echo "<th>number_expedient</th>";
            echo "<th>type</th>";
            echo "<th>file</th>";
            echo "<th>Editar</th>";
            echo "<th>Eliminar</th>";
            echo "<th>Ver</th>";
            echo "</tr>";
            foreach ($acts as $key => $value) {
                echo "<tr>";
                echo "<td>" . $value->getId() . "</td>";
                echo "<td>" . $value->getNumber_note() . "</td>";
                echo "<td>" . $value->getNumber_expedient() . "</td>";
                echo "<td>" . $value->getType() . "</td>";
                echo "<td>" . $value->getFile() . "</td>";
                echo "<td><a href='index.php?controller=act&method=edit&id=0'>Editar</a></td>";
                echo "<td><a href='index.php?controller=act&method=delete&id=0'>Eliminar</a></td>";
                echo "<td><a href='index.php?controller=act&method=show&id=0'>Ver</a></td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";

    }else{
        echo "No hay actas";
    }
    ?>


<?php include_once __DIR__ .'/../template/document-end.php';?>