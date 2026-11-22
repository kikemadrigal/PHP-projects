<?php include_once __DIR__ .'/../template/document-start.php';?>
    <section aria-labelledby="admin-menu-title">
        <header class="text-center py-3 border-bottom border-4 border-dark">
            <h1 id="admin-menu-title" class="h4 mb-0">Admin Menu / Menú de administrador</h1>
        </header>

        <div class="row g-0 min-vh-100">
            <section class="col-12 col-md-6 d-flex flex-column align-items-center justify-content-between py-5 border-end border-4 border-dark" aria-label="Filters">
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary rounded-0">Laboratories</button>
                    <button type="button" class="btn btn-secondary rounded-0">Notes</button>
                    <button type="button" class="btn btn-secondary rounded-0">Acts</button>
                    <button type="button" class="btn btn-secondary rounded-0">Invoicing</button>
                </div>

                <button type="button" class="btn btn-danger rounded-0 text-decoration-none fs-4">Show</button>
            </section>

            <section class="col-12 col-md-6 text-center py-5" aria-labelledby="file-title">
                <h2 id="file-title" class="h4">File</h2>
            </section>
        </div>
    </section>

<?php include_once __DIR__ .'/../template/document-end.php';?>