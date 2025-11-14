<?php
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/7e5b2d153f.js" crossorigin="anonymous"></script>
    <script defer src= "index.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Abasto Virtual</title>
    <style>
    html, body {
      height: 100%;
      margin: 0;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1; /* ocupa todo el espacio disponible */
      padding: 20px;
    }

    footer {
      background-color: rgb(25,25,25,0.5);
      color: white;
      text-align: center;
      padding: 15px 0;
    }
  </style>
  </head>
<body>
  <header class ="header">
    <nav class="navbar navbar-expand-lg bg-info">
      <a class="navbar-brand" href="#">Tu Agencia</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="nav justify-content-end">
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="index.php">Pagina Principal</a>
          </li>
          <li class="nav-item">
            <a href="agencias_registradas.php" target="_self" class="nav-link">Agencias Registradas</a>
          </li>
          <li class="nav-item">
            <a href="clientes_registrados.php" target="_self" class="nav-link">Clientes Registrados</a>
          </li>
          <li class="nav-item">
            <?php
            session_start();
            if (isset($_SESSION['rol'])) {
              if($_SESSION['rol'] == 'AGENCIA'){
                ?>
                  <a href="ver_producto.php" target="_self" class="nav-link">Registra Productos</a>
                <?php
              }
              else{
                ?>
                  <a href="comprar_producto.php" target="_self" class="nav-link">Comprar Productos</a>
                <?php
                }
            }
        ?>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <main>
      <?php include($content); ?>
  </main>
  <footer>
    <img src="logo app encuentraloaqqui.jpg" width="28" height="38" alt="logo" />Alizon Achacollo &copy; 2022 Todos los Derechos Reservados<img src="logo app encuentraloaqqui.jpg" width="28" height="38" alt="logo" />
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>
