<div class="container mt-3 mb-3">
  <p class="text-dark">
    Al registrarte como cliente, obtendrás varios beneficios como conocer acerca de ofertas y novedades de las diferentes empresas que forman parte de la plataforma. 
    Además, tendrás la oportunidad de verificar precios y calidad mediante la experiencia de los demás clientes.
  </p>

  <form action="registrocli.php" method="POST">
    <div class="row">
      <div class="col-sm-12 col-md-6 col-lg-6 offset-md-3 offset-lg-3 offset-xs-12">
        <div class="card">

          <div class="card-header bg-secondary bg-gradient">
            <h4 class="text-center mt-3 mb-3">Proporciona tus datos</h4>
          </div>

          <div class="card-body">
            <div class="form-floating mb-3">
              <input type="text" name="usuario" placeholder="Usuario" class="form-control" id="usuario">
              <label for="usuario">Usuario</label>
            </div>
            <div class="form-floating mb-3">
              <input type="password" name="clave" placeholder="Clave" class="form-control" id="clave">
              <label for="clave">Clave</label>
            </div>
            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="nombre" id="usuario" required placeholder="Nombre Completo">
              <label for="usuario">Nombre completo</label>
            </div>

            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="nombre_tienda" id="tienda" required placeholder="Nombre Tienda">
              <label for="tienda">Nombre Tienda</label>
            </div>

            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="telefono" id="telefono" required placeholder="Número celular">
              <label for="telefono">Número celular</label>
            </div>

            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="direccion" id="tienda2" required placeholder="Dirección">
              <label for="tienda2">Dirección</label>
            </div>

            <div class="form-floating mb-3">
              <input type="email" class="form-control" name="correo" id="correo" required placeholder="Correo Electronico">
              <label for="correo">Correo electrónico</label>
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-primary">Inscribir cliente</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
