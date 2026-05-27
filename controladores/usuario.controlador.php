<?php



class ControladorUsuarios

{

    /*-------------------------
 Mostrar Usuarios
--------------------------*/

    static public function ctrMostrarUsuarios($item, $valor)
    {
        $tabla = "usuarios";
        $respuesta = ModeloUsuarios::mdlMostrarUsuarios($tabla , $item, $valor);
        return $respuesta;
    }

    /*-------------------------
 Registro de Usuarios
--------------------------*/

    static public function ctrCrearUsuario()
    {
        if (isset($_POST["nuevoNombre"])) {

            $ruta = "";

            // Verificar que se subió un archivo sin errores
            if (isset($_FILES["nuevaFoto"]) && $_FILES["nuevaFoto"]["error"] === UPLOAD_ERR_OK) {

                $tmpName  = $_FILES["nuevaFoto"]["tmp_name"];
                $fileType = $_FILES["nuevaFoto"]["type"];

                // Validar que realmente es una imagen
                $infoImagen = @getimagesize($tmpName);

                if ($infoImagen !== false) {

                    list($ancho, $alto) = $infoImagen;
                    $nuevoAncho = 500;
                    $nuevoAlto  = 500;

                    $directorio = "vistas/img/usuarios/" . $_POST["nuevoNombre"];

                    // Crear directorio solo si no existe
                    if (!is_dir($directorio)) {
                        mkdir($directorio, 0755, true);
                    }

                    $aleatorio = mt_rand(100, 999);

                    if ($fileType == "image/jpeg") {

                        $ruta   = $directorio . "/" . $aleatorio . ".jpg";
                        $origen = imagecreatefromjpeg($tmpName);
                        $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
                        imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                        imagejpeg($destino, $ruta);
                        imagedestroy($origen);
                        imagedestroy($destino);
                    } elseif ($fileType == "image/png") {

                        $ruta    = $directorio . "/" . $aleatorio . ".png";
                        $origen  = imagecreatefrompng($tmpName);
                        $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

                        // Preservar transparencia en PNG
                        imagealphablending($destino, false);
                        imagesavealpha($destino, true);

                        imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
                        imagepng($destino, $ruta);
                        imagedestroy($origen);
                        imagedestroy($destino);
                    }
                }
            }

            $tabla = "usuarios";

            $encriptar = crypt($_POST["nuevoPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

            $datos = array(

                "nombre" => $_POST["nuevoNombre"],

                "usuario" => $_POST["nuevoUsuario"],

                "password" => $encriptar,

                "perfil" => $_POST["nuevoPerfil"],

                "foto" => $ruta

            );

            $respuesta = ModeloUsuarios::mdlIngresarUsuario($tabla, $datos);

            if ($respuesta == "ok") {

                echo "<script>
                    Swal.fire({

                        title: '¡El usuario ha sido guardado correctamente!',

                        icon: 'success',

                        }).then((result) =>{

                            window.location = 'usuarios';
                        });

                </script>";
            } {
            }
        }
    }
}
