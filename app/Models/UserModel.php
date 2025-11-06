<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id'; 
    protected $allowedFields = [
        'nombres',
        'apellidos',
        'nro_documento',
        'tipo_documento',
        'correo',
        'telefono',
        'id_rol',
        'estado',
        'registrado',
        'password'
    ];

    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $dateFormat = 'datetime';

}

?>