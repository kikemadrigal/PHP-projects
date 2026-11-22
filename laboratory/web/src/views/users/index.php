<?php include_once __DIR__ .'/../template/document-start.php';?>
    <h4>Users / Usuarios</h4>

    <?php
    /*
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL,
    user_name varchar(255) NOT NULL,
	email VARCHAR(150) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role ENUM('administrador', 'tecnico', 'revisor') NOT NULL DEFAULT 'tecnico',
	is_active BOOLEAN NOT NULL DEFAULT TRUE,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    */
    $users=$this->param;

    echo "<table class='table table-striped'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Id</th>";
    echo "<th>name</th>";
    echo "<th>user_name</th>";
    echo "<th>email</th>";
    echo "<th>role</th>";
    echo "<th>is_active</th>";
    echo "<th>created_at</th>";
    echo "<th>Editar</th>";
    echo "<th>Eliminar</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    foreach ($users as $key => $value) {
        echo "<tr>";
        echo "<td>" . $value->getId() . "</td>";
        echo "<td>" . $value->getName() . "</td>";
        echo "<td>" . $value->getUserName() . "</td>";
        echo "<td>" . $value->getEmail() . "</td>";
        echo "<td>" . $value->getRole() . "</td>";
        echo "<td>" . $value->getIs_active() . "</td>";
        echo "<td>" . $value->getCreated_at() . "</td>";
        echo "<td><a href='index.php?controller=users&method=edit&id=" . $value->getId() . "'>Editar</a></td>";
        echo "<td><a href='index.php?controller=users&method=delete&id=" . $value->getId() . "'>Eliminar</a></td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";

    ?>

<?php include_once __DIR__ .'/../template/document-end.php';?>