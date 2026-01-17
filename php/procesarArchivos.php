<?php
require("conexion.php");
// Función para procesar un archivo
function procesarArchivo($archivo, $dir, $tramite, $tipo, $idUsuario) {
    global $mysqli;

    $file_name = $archivo['name'];
    $file_temp = $archivo['tmp_name'];

    // Verifica si la extensión de los archivos está en la lista de formatos válidos
    $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array('.' . $extension, $GLOBALS['formatos'])) {
        $nuevoNombreArchivo = $tramite . "_" . $tipo . "_" . $idUsuario . "." . $extension;
        $route = $dir . $nuevoNombreArchivo;

        if (move_uploaded_file($file_temp, $route)) {
            // Verificar si el archivo ya existe en la base de datos
            $buscar = $mysqli->prepare("SELECT * FROM archivo WHERE idUser = ? AND (nombre = ? OR nombre LIKE ?)");
            $nombreArchivoUpdate = "new " . $nuevoNombreArchivo . "%";
            $buscar->bind_param("sss", $idUsuario, $nuevoNombreArchivo, $nombreArchivoUpdate);
            $buscar->execute();
            $resultado = $buscar->get_result();

            if ($resultado->num_rows > 0) {
                // El archivo ya existe en la base de datos
                return array('success' => true, 'estado' => 1);
            } else {
                // El archivo no existe en la base de datos, puedes proceder a insertarlo
                $sql = "INSERT INTO `archivo` (`nombre`, `tramite`, `tipo`, `url`, idUser) VALUES ('" . $nuevoNombreArchivo . "','" . $tramite . "','" . $tipo . "','" . $route . "'," . $idUsuario . ")";

                if ($mysqli->query($sql)) {
                    // Inserción exitosa
                    $idArchivoBD = $mysqli->insert_id;

                    // Fecha actual
                    $fecha = date("Y-m-d");

                    // Insertar en la tabla registro
                    $sqlRegistro = "INSERT INTO `registro` (`fecha`, `idUser`, `idArchivo`) VALUES ('$fecha', $idUsuario, $idArchivoBD)";
                    if ($mysqli->query($sqlRegistro)) {
                        // Registro exitoso
                        return array('success' => true, 'estado' => 0);
                    } else {
                        // Error en el registro
                        return array('success' => false, 'error' => 'Error al insertar datos en la tabla registro: ' . $mysqli->error, 'estado' => 0);
                    }
                } else {
                    // Error en la inserción de archivo
                    return array('success' => false, 'error' => 'Error al insertar datos en la tabla archivo: ' . $mysqli->error, 'estado' => 0);
                }
            }
        } else {
            // Error en la carga de los archivos
            return array('success' => false, 'error' => 'Error al mover el archivo.', 'estado' => 0);
        }
    } else {
        // Error en el formato
        return array('success' => false, 'error' => 'El formato del archivo no es válido. Solo se permiten archivos .docx, .doc y .pdf.', 'estado' => 0);
    }
}
?>
