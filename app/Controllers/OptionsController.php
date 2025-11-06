<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class OptionsController extends BaseController
{
    public function options()
    {
        // Establece los encabezados CORS adecuados
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

        // Finaliza la ejecución del script
        exit();
    }
}
