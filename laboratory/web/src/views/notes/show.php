<?php include_once __DIR__ .'/../template/document-start.php';?>
        <h4>Note / Albarán</h4>
        <?php $note=$this->param; ?>

        <table>
            <tr>
                <td>Number</td>
                <td><?php echo $note->getNumber(); ?></td>
            </tr>
            <tr>
                <td>Description</td>
                <td><?php echo $note->getDescription(); ?></td>
            </tr>
            <tr>
                <td>Sector</td>
                <td><?php echo $note->getSector(); ?></td>
            </tr>
            <tr>
                <td>File</td>
                <td><?php echo $note->getFile(); ?></td>
            </tr>
            <tr>
                <td>Element</td>
                <td><?php echo $note->getElement(); ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><?php echo $note->getStatus(); ?></td>
            </tr>
            <tr>
                <td>Sampling Date</td>
                <td><?php echo $note->getSampling_date(); ?></td>
            </tr>
            <tr>
                <td>Observations</td>
                <td><?php echo $note->getObservations(); ?></td>
            </tr>
            <tr>
                <td>Id Laboratory</td>
                <td><?php echo $note->getIdLaboratory(); ?></td>
            </tr>
            <tr>
                <td>Id Class</td>
                <td><?php echo $note->getIdClass(); ?></td>
            </tr>
        </table>

<?php include_once __DIR__ .'/../template/document-end.php';?>