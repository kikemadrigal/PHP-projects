<?php include_once __DIR__ .'/../template/document-start.php';?>

    <section aria-labelledby="user-menu-title">
        <header class="text-center py-3 border-bottom border-4 border-dark">
            <h1 id="user-menu-title" class="h4 mb-0">user Menu / Menú de usuario</h1>
        </header>

        <div class="row g-0 min-vh-100">
            <section class="col-12 col-md-6 d-flex flex-column align-items-center justify-content-between py-5 border-end border-4 border-dark" aria-label="Filters">
                <!--<div class="d-flex flex-wrap justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary rounded-0">Laboratory</button>
                    <button type="button" class="btn btn-secondary rounded-0">class</button>
                    <button type="button" class="btn btn-secondary rounded-0">element</button>
                    <button type="button" class="btn btn-secondary rounded-0">number</button>
                </div>-->
                <table class='table table-striped'>
                <tbody>
                <tr>
                    <th><button type="button" class="btn btn-secondary rounded-0">Laboratory</button></th>
                    <th><button type="button" class="btn btn-secondary rounded-0">class</button></th>
                    <th><button type="button" class="btn btn-secondary rounded-0">element</button></th>
                    <th><button type="button" class="btn btn-secondary rounded-0">number</button></th>
                </tr>
                </tbody>
                <?php
                $array=$this->param;
                $laboratory_names=$this->param2;

                if (isset($array) && $array != null) {
                    $count=0;
                    foreach ($array as $key => $value) {
                       
                        echo "<tr>";
                            echo "<td>".$value->getIdLaboratory()." (" . $laboratory_names[$count] . ")</td>";
                            echo "<td>" . $value->getIdClass() . "</td>";
                            echo "<td>" . $value->getElement() . "</td>";
                            echo "<td>" . $value->getNumber() . "</td>";                            
                        echo "</tr>";
                         $count++;
                    }
                    echo "</table>";
                }else{
                    echo "No se encontraron albaranes";
                }
                ?>
                <button type="button" class="btn btn-danger rounded-0 text-decoration-none fs-4">Show</button>
            </section>

            <section class="col-12 col-md-6 text-center py-5" aria-labelledby="file-title">
                <h2 id="file-title" class="h4">File</h2>
                <p>2024/diciembre/ALB-002.pdf</p>
            </section>
        </div>
    </section>

<?php include_once __DIR__ .'/../template/document-end.php';?>