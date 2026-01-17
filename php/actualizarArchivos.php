<?php
function actualizarArchivo($archivo, $dir, $tramite, $tipo, $idUsuario) {
    global $mysqli;

    $file_name = $archivo['name'];
    $file_temp = $archivo['tmp_name'];

    // Verifica si la extensión de los archivos está en la lista de formatos válidos
    $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array('.' . $extension, $GLOBALS['formatos'])) {
        $nuevoNombreArchivo ="new ". $tramite . "_" . $tipo . "_" . $idUsuario . "." . $extension;
        $route = $dir . $nuevoNombreArchivo;

        // Obtener el ID del archivo antes de la actualización
        $result = $mysqli->query("SELECT idArchivo FROM archivo WHERE idUser = $idUsuario AND tipo = '$tipo'");
        $row = $result->fetch_assoc();
        $idArchivo = $row['idArchivo'];

        if (move_uploaded_file($file_temp, $route)) {
            // Actualizar el registro existente en la tabla archivo
            $sql = "UPDATE archivo SET nombre = '$nuevoNombreArchivo', url = '$route' WHERE idArchivo = $idArchivo";

            if ($mysqli->query($sql)) {
                // Actualización exitosa

                $fecha = date("Y-m-d");

                // Actualizar la fecha en la tabla registro
                $sqlRegistro = "UPDATE registro SET fecha = '$fecha' WHERE idUser = $idUsuario AND idArchivo = $idArchivo";

                if ($mysqli->query($sqlRegistro)) {
                    return array('success' => true);
                } else {
                    return array('success' => false, 'error' => 'Error al actualizar la fecha en la tabla registro: ' . $mysqli->error);
                }
            } else {
                // Error en la actualización de archivo
                return array('success' => false, 'error' => 'Error al actualizar datos en la tabla archivo: ' . $mysqli->error);
            }
        } else {
            // Error en la carga de los archivos
            return array('success' => false, 'error' => 'Error al mover el archivo.');
        }
    } else {
        // Error en el formato
        return array('success' => false, 'error' => 'El formato del archivo no es válido. Solo se permiten archivos .docx, .doc y .pdf.');
    }
}
?>