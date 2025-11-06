<?php

namespace App\Models;

use CodeIgniter\Model;

class CursosModel extends Model
{
    protected $table      = 'cursos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nombre_curso',
        'descripcion',
        'url_video',
        'url_imagen_course',
        'id_moodle'
    ];

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    
}