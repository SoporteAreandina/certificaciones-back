<?php

if (! function_exists('mi_funcion_helper')) {
    function mi_funcion_helper($parametro)
    {
        // Lógica de la función
        return $parametro . ' procesado';
    }
}

if (! function_exists('cargar_archivo')) {
function cargar_archivo($file, $name){


    if ($file->isValid() && !$file->hasMoved()) {
            
        $fileExtension = $file->getClientExtension();
        $fileName = $name . '.' . $fileExtension;
        $filePath = 'public/adjuntos/' . $fileName;
        $file->move(FCPATH  . 'public/adjuntos', $fileName);

        return $filePath;
    }else {
        return '';
    }

}
}

function eliminar_archivo($filePath){

    if (file_exists($filePath)) {
        if (unlink($filePath)) {
            return 'eliminado';
        } else {
            return 'no se elimino';
        }
    } else {
        return 'archivo no encontrado';
    }

}

function curlMoodleRestV1($obj)
{
    $postData = is_array($obj) ? $obj : (array) $obj;
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_URL => 'https://servicios.areandina.edu.co/moodleRest/v1/request.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => http_build_query($postData),
    ));
    $response = curl_exec($curl);

    // Registrar errores si los hay
    if (curl_errno($curl)) {
        $error = curl_error($curl);
        log_message('error', 'CURL Error: ' . $error);
    }

    curl_close($curl);
    return $response;
}
