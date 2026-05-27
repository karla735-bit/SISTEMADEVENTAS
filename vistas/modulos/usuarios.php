 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
     <!-- Content Header (Page header) -->
     <section class="content-header">
         <h1>
             administrar usuarios

         </h1>
         <ol class="breadcrumb">
             <li><a href="#"><i class="fa fa-dashboard"></i> inicio</a></li>

             <li class="active">administrar usuarios</li>
         </ol>
     </section>

     <!-- Main content -->
     <section class="content">

         <!-- Default box -->
         <div class="box">
             <div class="box-header with-border">


                 <button type="button" class="btn btn-primary" data-toggle="modal"
                     data-target="#modalAgregarUsuario">
                     agregar usuario</button>

             </div>
             <div class="box-body">


                 <table class="table table-bordered table-striped dt-responsive tablas" width="100%">


                     <thead>

                         <tr>

                             <th># </th>
                             <th>nombre </th>
                             <th>usuario </th>
                             <th>foto </th>
                             <th>perfil </th>
                             <th>estado </th>
                             <th>acciones </th>

                         </tr>

                     </thead>

                     <?php
                     $item = null;
                     $valor = null;


                        $usuarios = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);

                        foreach ($usuarios  as $key => $value) {
 
                            echo '
                
                 <tr>

                             <td>' . $value["id"] . '</td>
                             <td>' . $value["nombre"] . '</td>
                             <td>' . $value["usuario"] . '</td>
                             <td><img src="' . $value["foto"] . '" width="40px"></td>
                             <td>' . $value["perfil"] . '</td>
                             <td><button class="btn btn-success btn-xs">activado</button></td>
                             <td>

                                 <div class="btn-group">

                                     <button class="btn btn-primary btnEsitarUsuario" idUsuario="' . $value["id"] . '" data-toggle="modal" data-target="#modalEditarUsuario">

                                         <i class="fa fa-pencil"></i>

                                     </button> 


                                     <button class="btn btn-danger btnEliminarUsuario" idUsuario="' . $value["id"] . '" 
                                     fotoUsuario="' . $value["foto"] . '" usuario="' . $value["usuario"] . '">

                                         <i class="fa fa-times"></i>

                                     </button>




                                 </div>

                             </td>

                         </tr>

                ';
                            # code...
                        }


                        ?>

                     <tbody>



                     </tbody>


                 </table>


             </div>

         </div>

     </section>
 </div>


 <!-------------------------
 Modal Agregar Usuario
-------------------------->

 <div id="modalAgregarUsuario" class="modal fade" role="dialog">

     <div class="modal-dialog">

         <div class="modal-content">

             <form role="form" method="post" enctype="multipart/form-data">


                 <!-------------------------
                    Cabeza del Modal
                 -------------------------->


                 <div class="modal-header" style="background:#3c8dbc; color:white">

                     <button type="button" class="close" data-dismiss="modal">&times;</button>

                     <h4 class="modal-tittle">Agregar Usuario</h4>

                 </div>


                 <!-------------------------
                    Cuerpo del Modal
                -------------------------->

                 <div class="modal-body">
                     <div class="box-body">

                         <!---Entrada para el nombre--->

                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon">

                                     <i class="fa fa-user"></i>

                                 </span>

                                 <input type="text" class="form-control input-lg" name="nuevoNombre"
                                     placeholder="Ingresar Nombre" required>



                             </div>
                         </div>

                         <!---Entrada para el usuario--->

                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon">

                                     <i class="fa fa-key"></i>

                                 </span>

                                 <input type="text" class="form-control input-lg" name="nuevoUsuario"
                                     placeholder="Ingresar Usuario" id="nuevoUsuario" required>



                             </div>
                         </div>

                         <!---Entrada para la contraseña--->

                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon">

                                     <i class="fa fa-lock"></i>

                                 </span>

                                 <input type="text" class="form-control input-lg" name="nuevoPassword"
                                     placeholder="Ingresar Contraseña" required>



                             </div>
                         </div>

                         <!---Entrada para sleccionar su perfil--->

                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon">

                                     <i class="fa fa-users"></i>

                                 </span>

                                 <select class="form-control input-lg" name="nuevoPerfil">

                                     <option value="">Sleccionar perfil</option>
                                     <option value="Administrador">Administrador</option>
                                     <option value="Especial">Especial</option>
                                     <option value="Vendedor">Vendedor</option>

                                 </select>



                             </div>
                         </div>

                         <!---Entrada para subir foto--->

                         <div class="for,-gorup">

                             <div class="panel">Subir Foto</div>

                             <input type="file" class="nuevaFoto" name="nuevaFoto">

                             <p class="help-block">Peso maximo de la foto 2MB</p>

                             <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizar"
                                 width="200px" height="200px">

                         </div>

                     </div>
                 </div>

                 <!---Pie del modal--->

                 <div class="modal-footer">

                     <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                     <button type="submit" class="btn btn-primary">Guardar Usuario</button>

                 </div>

                 <?php

                    $crearUsuario = new ControladorUsuarios();
                    $crearUsuario->ctrCrearUsuario();

                    ?>




             </form>

         </div>
     </div>
 </div>

 <!-------------------------
 Modal Editar Usuario
-------------------------->

 <div id="modalEditarUsuario" class="modal fade" role="dialog">

     <div class="modal-dialog">

         <div class="modal-content">

             <form role="form" method="post" enctype="multipart/form-data">

                 <!-------------------------
                    Cabeza del Modal
                 -------------------------->


                 <div class="modal-header" style="background:#3c8dbc; color:white">
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                     <h4 class="modal-tittle">Editar Usuario</h4>
                 </div>


                 <!-------------------------
                    Cuerpo del Modal
                -------------------------->
                 <div class="modal-body">
                     <div class="box-body">

                         <!---Entrada para el nombre--->

                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon"><i class="fa fa-user "></i></span>
                                 <input type="text" class="form-control input-lg" id="editarNombre"
                                     name="editarNombre" value="" required>
                             </div>
                         </div>

                         <!---Entrada para el usuario--->
                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon"><i class="fa fa-key "></i></span>
                                 <input type="text" class="form-control input-lg" id="editarUsuario"
                                     name="editarUsuario" value="" readonly>
                             </div>
                         </div>

                         <!---Entrada para la contraseña--->
                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon"><i class="fa fa-lock "></i></span>
                                 <input type="text" class="form-control input-lg" name="editarPassword"
                                     placeholder="Escriba la nueva contraseña">
                                 <input type="hidden" id="passwordActual" name="passwordActual">
                             </div>
                         </div>

                         <!---Entrada para sleccionar su perfil--->
                         <div class="form-group">

                             <div class="input-group">

                                 <span class="input-group-addon"><i class="fa fa-users "></i></span>
                                 <select class="form-control input-lg" name="editarPerfil">
                                     <option value="" id="editarPerfil"></option>
                                     <option value="Administrador">Administrador</option>
                                     <option value="Especial">Especial</option>
                                     <option value="Vendedor">Vendedor</option>
                                 </select>
                             </div>
                         </div>

                         <!---Entrada para subir foto--->
                         <div class="form-group">

                             <div class="panel">Subir Foto</div>

                             <input type="file" class="nuevaFoto" name="editarFoto">

                             <p class="help-block">Peso maximo de la foto 2MB</p>
                             <img src="vistas/img/usuarios/default/anonymous.png"
                                 class="img-thumbnail previsualizar" width="100px">
                             <input type="hidden" name="fotoActual" id="fotoActual">
                         </div>
                     </div>
                 </div>

                 <!---Pie del modal--->
                 <div class="modal-footer">

                     <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                     <button type="submit" class="btn btn-primary">Modificar Usuario</button>
                 </div>

             </form>
         </div>
     </div>
 </div>