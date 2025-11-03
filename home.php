<div class="container mb-3">
  <br>
  <h4 style="font-size: 1.5rem; text-align: justify;">Bienvenido a Agencias Virtuales, aqui te proporcionamos todos los insumos que necesitas para tu negocio en cuanto a alimentos procesados se refiere, y te presentamos todas las propuestas disponibles para incrementar tus ganancias. </h4>
  <h6 class="text-center text-secondary mb-3">Si ya tienes una cuenta, ingresa mediante tus credenciales, gracias.</h6>
  <div class="row">
    <div class="col-sm-12 col-md-6 col-lg-6 offset-md-3 offset-lg-3 offset-xs-12">
      <div class="card">
        <div class="card-header bg-info bg-gradient m-2">
          <h5>Iniciar Sesión</h5>
        </div>
        <div class="card-body">
          <form action="validar.php" method="POST">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="usuario" placeholder="Ingrese nombre de usuario" name="usuario">
              <label for="usuario">Usuario</label>
            </div>
            <div class="form-floating mb-3">
              <input type="password" class="form-control" id="clave" placeholder="Ingrese contraseña" name="clave">
              <label for="clave">Contraseña</label>
            </div>
            <div class="text-center">
              <button type="submit" name="enviar" class="btn btn-primary">Validar</button> <hr>
            </div>
            <span class="text-secondary">Si no tienes tu cuenta de usuario registrate</small> <br>
            <span class="text-secondary">Crea tu cuenta agencia aqui <a href=registrar_agencia.php><b>Registrarse</b></a></small> <br>
            <span class="text-secondary">Crea tu cuenta cliente aqui <a href=registrar_cliente.php><b>Registrarse</b></a></span> <br>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
