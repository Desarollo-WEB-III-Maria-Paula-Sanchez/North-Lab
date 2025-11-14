<?php session_start(); ?>

<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">
            <img src="images/logo/northwind_T.png" alt="" width="65%">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">

                <!-- Ítems visibles para todos -->
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="categories.php">Categorías</a>
                </li>

                <?php 
                /* =======================================================
                    ADMINISTRADOR
                ======================================================= */
                if (isset($_SESSION["autenticado"]) && $_SESSION["autenticado"] == "SI") { ?>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>

                    <!-- ADMIN: ver las órdenes -->
                    <li class="nav-item">
                        <a class="nav-link" href="admin_ordenes.php">Órdenes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="codes/salir.php">Salir</a>
                    </li>


                <?php 
                /* =======================================================
                    CLIENTE LOGUEADO
                ======================================================= */
                } elseif (isset($_SESSION["cliente"])) { ?>

                    <!-- Mostrar nombre del cliente opcional -->
                    <li class="nav-item">
                        <span class="nav-link">
                            Hola, <strong><?php echo $_SESSION["cliente_nombre"]; ?></strong>
                        </span>
                    </li>

                    <!-- Carrito -->
                    <li class="nav-item">
                        <a class="nav-link" href="carrito.php">
                            🛒 Mi Carrito
                            <?php 
                                if (!empty($_SESSION['carrito'])) {
                                    echo "(" . array_sum(array_column($_SESSION['carrito'], 'cantidad')) . ")";
                                }
                            ?>
                        </a>
                    </li>

                    <!-- Historial de compras -->
                    <li class="nav-item">
                        <a class="nav-link" href="mis_ordenes.php">Mis Órdenes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="cliente_salir.php">Cerrar Sesión</a>
                    </li>

                <?php 
                /* =======================================================
                    VISITANTE
                ======================================================= */
                } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="login_cliente.php">Login Cliente</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="registro_cliente.php">Registrar Cliente</a>
                    </li>

                <?php } ?>

            </ul>
        </div>

    </div>
</nav>

