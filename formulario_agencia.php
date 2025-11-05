<style type="text/css">
  body {
    background-image: url(tubito.jpg);
    background-size: 100% 100%;
    background-attachment: fixed;
  }
</style>
</head>
  <div class="container mt-3">
    <h5 class="text-center text-primary">REGISTRAR AGENCIA</h5>
    <div class="container">
    <h6 class="text-primary">Si desea ser parte de esta plataforma debe realizar aportes segun los requerimientos de su empresa y/o negocio, nuestros supervisiores se pondran en contacto con usted mediente los datos que proporcione</h6>
    <form action="registroso.php" method="POST">
      <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-6 offset-md-3 offset-lg-3 offset-xs-12">
          <div class="card p-2">
            <div class="card-header">
              <h6 class="text-primary text-center">Proporciona tus datos</h6>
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
                <input type="text" name="nombre" placeholder="Nombre completo" class="form-control" id="field1">
                <label for="field1">Nombre completo</label>
              </div>
              <div class="form-floating mb-3">
                <input type="text" name="nombre_negocio" placeholder="Nombre de tu negocio" class="form-control" id="field2">
                <label for="field2">Nombre de tu negocio</label>
              </div>
              <div class="form-floating mb-3">
                <input type="email" name="correo" placeholder="Correo electronico" class="form-control" id="field3">
                <label for="field3">Correo electronico</label>
              </div>
              <div class="form-floating mb-3">
                <input type="text" name="telefono" placeholder="Numero celular" class="form-control" id="field4">
                <label for="field4">Numero celular</label>
              </div>
              <div class="form-floating mb-3">
                <input type="text" name="direccion_negocio" placeholder="Direccion de tu negocio" class="form-control" id="field5">
                <label for="field5">Direccion de tu negocio</label>
              </div>
              <div class="text-center">
                <button class="btn btn-primary" type="submit">Inscribir Agencia</button>
              </div>
            </div>
            <span class="text-primary">Nos pondremos en contacto a la brevedad posible</span>
            <span class="azul">Ingresa a tu cuenta aqui <a class="negro" href=index.php>Accede a tu cuenta</a></span>
          </div>
        </div>
      </div>
    </form>
  </div>