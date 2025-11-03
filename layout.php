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
  </head>
<body>
  <header class ="header">
    <nav class="navbar navbar-expand-lg bg-info">
      <a class="navbar-brand text-white" href=index.php>AGENCIAS VIRTUALES</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="nav justify-content-end">
          <!-- <li class="nav-item">
            <a class="nav-link  text-white" aria-current="page" href="inicio.html">Registrar Agencia</a>
          </li>
          <li class="nav-item">
            <a href="ingrecliente.html" target="_self" class="nav-link text-white">Cuenta Cliente</a>
          </li> -->
          <li class="nav-item">
            <a onclick="alert('proximamente')" href="#" target="_self" class="nav-link text-white">Clientes Premium</a>
          </li>
          <li class="nav-item">
            <a onclick="alert('proximamente')" href="#" target="_self" class="nav-link text-white">Promociones</a>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <main>
      <?php include($content); ?>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
