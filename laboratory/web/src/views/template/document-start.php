<!doctype html>
<html lang="es" data-bs-theme="light">
    <head>
        <title>Lab-TL</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
           <nav
            class="navbar navbar-expand-md navbar-dark" style="background-color: #373a3b;"
           >
            <div class="container">
                <!-- <a class="navbar-brand" href="home">Lab-TL</a> -->
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="home" aria-current="page"
                                >Home
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about">About</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                id="dropdownId"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                                >More...</a
                            >
                            <div
                                class="dropdown-menu"
                                aria-labelledby="dropdownId"
                            >
                                <a class="dropdown-item" href="users">Users</a>
                                <a class="dropdown-item" href="laboratories">Laboratories</a>
                                <a class="dropdown-item" href="tests">Tests</a>
                                <a class="dropdown-item" href="notes">Notes</a>
                                <a class="dropdown-item" href="acts">Acts</a>
                                <a class="dropdown-item" href="results" target="_blank">Results</a>

                                <a class="dropdown-item" href="invoicings">Invoicing</a>
                                <hr>
                                <a class="dropdown-item" href="schema">Esquema</a>
 
                            </div>
                        </li>
                        <li class="nav-item nav-link">User: <?php echo isset($_SESSION['user']) ? $_SESSION['user']."   <a href='".PATHSERVER."auth/logout' class='btn btn-outline-secondary btn-sm'>Logout</a>" : 'not logged in'; ?></li>
                        
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                        <input
                            class="form-control me-sm-2"
                            type="text"
                            placeholder="Search"
                        />
                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                            Search
                        </button>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main></main>
        <div class="container">

