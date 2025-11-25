<?php
$txtID=(isset($_POST['txtID']))?$_POST['txtID']:"";
$txtNombre=(isset($_POST['txtNombre']))?$_POST['txtNombre']:"";
$txtApellidos=(isset($_POST['txtApellidos']))?$_POST['txtApellidos']:"";
$txtPasaporte=(isset($_POST['txtPasaporte']))?$_POST['txtPasaporte']:"";
$txtNacionalidad=(isset($_POST['txtNacionalidad']))?$_POST['txtNacionalidad']:"";
$txtTelefono=(isset($_POST['txtTelefono']))?$_POST['txtTelefono']:"";
$txtDireccion=(isset($_POST['txtDireccion']))?$_POST['txtDireccion']:"";
$txtFoto=(isset($_FILES['txtFoto']["name"]))?$_FILES['txtFoto']:"";

$txtCorreo=(isset($_POST['txtCorreo']))?$_POST['txtCorreo']:"";


$accion=(isset($_POST['accion']))?$_POST['accion']:"";

include("../conexion/conexion.php");
switch ($accion) {
    case "btnAgregar":
        $sentencia=$pdo->prepare("INSERT INTO usuarios(Nombre,Apellidos,Pasaporte,Nacionalidad,Telefono,Direccion,Foto,Correo)
        VALUES (:Nombre,:Apellidos,:Pasaporte,:Nacionalidad,:Telefono,:Direccion,:Foto,:Correo)");

$sentencia->bindParam(':Nombre',$txtNombre);
$sentencia->bindParam(':Apellidos',$txtApellidos);
$sentencia->bindParam(':Pasaporte',$txtPasaporte);
$sentencia->bindParam(':Nacionalidad',$txtNacionalidad);
$sentencia->bindParam(':Telefono',$txtTelefono);
$sentencia->bindParam(':Direccion',$txtDireccion);
$sentencia->bindParam(':Foto',$txtFoto);
$sentencia->bindParam(':Correo',$txtCorreo);
$sentencia->execute();

echo $txtID;
echo "Preseionaste btnAgregar";
        break;

         
    case "btnModificar":

        $sentencia=$pdo->prepare(" UPDATE usuarios SET  Nombre=:Nombre,
        Apellidos=:Apellidos,
        Pasaporte=:Pasaporte,
        Nacionalidad=:Nacionalidad,
        Telefono=:Telefono,
        Direccion=:Direccion,
        Foto=:Foto,
        Correo=:Correo WHERE id=:id");

$sentencia->bindParam(':Nombre',$txtNombre);
$sentencia->bindParam(':Apellidos',$txtApellidos);
$sentencia->bindParam(':Pasaporte',$txtPasaporte);
$sentencia->bindParam(':Nacionalidad',$txtNacionalidad);
$sentencia->bindParam(':Telefono',$txtTelefono);
$sentencia->bindParam(':Direccion',$txtDireccion);
$sentencia->bindParam(':Foto',$txtFoto);
$sentencia->bindParam(':Correo',$txtCorreo);
$sentencia->bindParam(':id',$txtID);

$sentencia->execute();

header('Location: index.php');

echo $txtID;
echo "preseionaste btnModificar";
            break;
    case "btnEliminar":


$sentencia=$pdo->prepare(" DELETE FROM usuarios WHERE id=:id");

$sentencia->bindParam(':id',$txtID);

$sentencia->execute();
echo $txtID;
echo "preseionaste btnEliminar";
header('Location: index.php');


            break;
    case "btnCancelar":

}
 $sentencia= $pdo->prepare("SELECT * FROM `usuarios` WHERE 1");
 $sentencia->execute();
 $listausuarios=$sentencia->fetchALL(PDO::FETCH_ASSOC);

 print_r($listausuarios);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema migracion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" ></script>

</head>
<body>
<h1 style="text-align: center;">Registro de inmigrantes - MigraSistem</h1>
    <div class="container">
        <form action="" method="post" enctype="multipart/form-data">


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">SISTEMA MIGRASISTEM</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-row">
        <input type="hidden" required name="txtID" id="txtID"
value="<?php echo $txtID; ?>">
<br>

<label>Nombre:</label>
<input type="text" class="form-control" required name="txtNombre"  <?php echo $txtNombre; ?>id="txtNombre"
value="<?php echo $txtNombre; ?>">
<br>

<label>Apellidos:</label>
<input type="text" class="form-control" required name="txtApellidos" id="txtApellidos"
value="<?php echo $txtApellidos; ?>">
<br>

<label>Pasaporte:</label>
<input type="text"  class="form-control" required name="txtPasaporte" id="txtPasaporte"
value="<?php echo $txtPasaporte; ?>">
<br>

<label>Nacionalidad:</label>
<input type="text" class="form-control" required name="txtNacionalidad" id="txtNacionalidad"
value="<?php echo $txtNacionalidad; ?>">
<br>

<label>Telefono:</label>
<input type="text" class="form-control" required name="txtTelefono" id="txtTelefono"
value="<?php echo $txtTelefono; ?>">
<br>

<label>Direccion:</label>
<input type="text" class="form-control" required name="txtDireccion" id="txtDireccion"
value="<?php echo $txtDireccion; ?>">
<br>

<label>Foto:</label>
<input type="file" class="form-control" accept="image/*" name="txtFoto" id="txtFoto"
value="<?php echo $txtFoto; ?>">
<br>

<label>Correo:</label>
<input type="email" class="form-control" required name="txtCorreo" id="txtCorreo"
value="<?php echo $txtCorreo; ?>">
<br>

        </div>
      </div>
      <div class="modal-footer">
         <button value="btnAgregar" class="btn btn-success" type="submit" name="accion">Agregar</button>
            <button value="btnModificar" class="btn btn-warning" type="submit" name="accion">Modificar</button>
            <button value="btnEliminar" class="btn btn-danger" type="submit" name="accion">Eliminar</button>
            <button value="btnCancelar" class="btn btn-primary" type="submit" name="accion">Cancelar</button>

      </div>
    </div>
  </div>
</div>


        <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
Agregar registro +
</button>



           

        </form>

        <div class="row">

        <table class="table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre Completo</th>
                    <th>Pasaporte</th>
                    <th>Nacionalidad</th>
                    <th>Telefono</th>
                    <th>Direccion</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <?php foreach($listausuarios as $usuarios){ ?>
            <tr>
                <td><img class="img-thubnail" width="100px" src="../imagenes/<?php echo $usuarios['Foto'];?>"/></td>
                <td><?php echo $usuarios['Nombre']; ?> <?php echo $usuarios['Apellidos']; ?></td>
                <td><?php echo $usuarios['Pasaporte']; ?></td>
                <td><?php echo $usuarios['Nacionalidad']; ?></td>
                <td><?php echo $usuarios['Telefono']; ?></td>
                <td><?php echo $usuarios['Direccion']; ?></td>
                <td><?php echo $usuarios['Correo']; ?></td>

                <td>
                    <form action="" method="post">

                    <input type="hidden" name="txtID" value="<?php echo $usuarios['ID']; ?>">
                    <input type="hidden" name="txtNombre" value="<?php echo $usuarios['Nombre']; ?>">
                    <input type="hidden" name="txtApellidos" value="<?php echo $usuarios['Apellidos']; ?>">
                    <input type="hidden" name="txtPasaporte" value="<?php echo $usuarios['Pasaporte']; ?>">
                    <input type="hidden" name="txtNacionalidad" value="<?php echo $usuarios['Nacionalidad']; ?>">
                    <input type="hidden" name="txtTelefono" value="<?php echo $usuarios['Telefono']; ?>">
                    <input type="hidden" name="txtDireccion" value="<?php echo $usuarios['Direccion']; ?>">
                    <input type="hidden" name="txtFoto" value="<?php echo $usuarios['Foto']; ?>">
                    <input type="hidden" name="txtCorreo" value="<?php echo $usuarios['Correo']; ?>">

                    <input type="submit" value="Seleccionar" class="btn btn-success" name="accion">
                                <button value="btnEliminar" class="btn btn-danger" type="submit" name="accion">Eliminar</button>


                    </form>
                </td>
                

            </tr>
            
<?php } ?>
        </table>

        </div>

    </div>
</body>
</html>