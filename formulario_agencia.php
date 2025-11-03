<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styleform.css">
    <script
	src="https://kit.fontawesome.com/7e5b2d153f.js" crossorigin="anonymous"></script>
    <script defer src= "index.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>abastovirtual</title>
<style type="text/css">
  body {
    background-image: url(tubito.jpg);
    background-size: 100% 100%;
    background-attachment: fixed;
  }
</style>
</head>
  <div class="container">
    <h4 class="text-center text-primary mt-3 mb-3">REGISTRAR AGENCIA</h4>
    <div class="container">
    <h5 class="text-primary">Si desea ser parte de esta plataforma debe realizar aportes segun los requerimientos de su empresa y/o negocio, nuestros supervisiores se pondran en contacto con usted mediente los datos que proporcione</h5>
    <form action="registroso.php" method="POST">
      <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-6 offset-md-3 offset-lg-3 offset-xs-12">
          <div class="card p-2">
            <div class="card-header">
              <h4 class="text-primary text-center">Proporciona tus datos</h4>
            </div>
            <div class="card-body">
              <div class="form-floating mb-3">
                <input type="text" name="nombre" placeholder="Ingresa tu nombre completo" class="form-control" id="field1">
                <label for="field1">Ingresa tu nombre completo</label>
              </div>
              <div class="form-floating mb-3">
                <input type="text" name="nombre_negocio" placeholder="Ingresa el nombre de tu negocio" class="form-control" id="field2">
                <label for="field2">Ingresa el nombre de tu negocio</label>
              </div>
              <div class="form-floating mb-3">
                <input type="email" name="correo" placeholder="Ingresa su correo electronico" class="form-control" id="field3">
                <label for="field3">Ingresa su correo electronico</label>
              </div>
              <div class="form-floating mb-3">
                <input type="text" name="telefono" placeholder="Ingrese su numero celular" class="form-control" id="field4">
                <label for="field4">Ingrese su numero celular</label>
              </div>
              <div class="form-floating mb-3">
                <input type="text" name="direccion_negocio" placeholder="Direccion de tu negocio" class="form-control" id="field5">
                <label for="field5">Direccion de tu negocio</label>
              </div>
              <div class="form-floating mb-3">
                <input type="number" name="nro_producto" placeholder="Cuantos tipos de productos ofreceras en la plataforma" class="form-control" id="field6" required>
                <label for="field6">Cuantos tipos de productos ofreceras en la plataforma</label>
              </div>
              <div class="text-center">
                <button class="btn btn-primary" type="submit">Inscribir socio</button>
              </div>
            </div>
            <span class="text-primary">Nos pondremos en contacto a la brevedad posible</span>
            <span class="azul">Ingresa a tu cuenta aqui <a class="negro" href=index.php>Accede a tu cuenta</a></span>
          </div>
        </div>
      </div>
    </form>
  </div>