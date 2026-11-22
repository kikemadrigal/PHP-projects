<?php include_once __DIR__ .'/../template/document-start.php';?>
        <h4>Delivery Notes / Albaranes</h4>

        <?php
        //echo var_dump($this->param);
        /*
        id INT AUTO_INCREMENT ,
        number VARCHAR(40) NOT NULL UNIQUE,
        description VARCHAR(255) NOT NULL,
        sector varchar(255) not null,
        file varchar(255) not null,
        element varchar(255),
        status ENUM('recibida', 'en_analisis', 'analizada', 'rechazada') NOT NULL DEFAULT 'recibida',
        sampling_date DATE,
        observations TEXT,
        id_laboratory int not null,
        id_class int not null,
        primary key (id)
        */
        $notes=$this->param;
        if (isset($notes) && $notes != null) {
            echo "<table class='table table-striped'>"; 
            echo "<tbody>";
                echo "<tr>";
                echo "<th>Id</th>";
                echo "<th>number</th>";
                echo "<th>description</th>";
                echo "<th>sector</th>";
                echo "<th>file</th>";
                echo "<th>element</th>";
                echo "<th>status</th>";
                echo "<th>sampling_date</th>";
                echo "<th>observations</th>";
                echo "<th>id_laboratory</th>";
                echo "<th>id_class</th>";
                echo "<th>Editar</th>";
                echo "<th>Eliminar</th>";
                echo "<th>Ver</th>";
            echo "</tr>";
            foreach ($notes as $key => $value) {
                echo "<tr>";
                    echo "<td>" . $value->getId() . "</td>";
                    echo "<td>" . $value->getNumber() . "</td>";
                    echo "<td>" . $value->getDescription() . "</td>";
                    echo "<td>" . $value->getSector() . "</td>";
                    echo "<td>" . $value->getFile() . "</td>";
                    echo "<td>" . $value->getElement() . "</td>";
                    echo "<td>" . $value->getStatus() . "</td>";
                    echo "<td>" . $value->getSampling_date() . "</td>";
                    echo "<td>" . $value->getObservations() . "</td>";
                    echo "<td>" . $value->getIdLaboratory() . "</td>";
                    echo "<td>" . $value->getIdClass() . "</td>";
                    echo "<td>Editar</td>";
                    echo "<td>Eliminar</td>";
                    echo "<td>Ver</td>";
                echo "</tr>";
            }
            echo "</table>";
        }else{
            echo "No se encontraron albaranes";
        }
        ?>
<?php include_once __DIR__ .'/../template/document-end.php';?>