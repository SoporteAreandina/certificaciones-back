<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentModel extends Model
{
    protected $table      = 'enrollments';
    protected $primaryKey = 'id';

    protected $allowedFields = ['id_usuario', 'id_curso', 'username', 'insignia', 'estado'];

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function existsEnrollment($userId, $courseId)
    {
        return $this->where('id_usuario', $userId)
                    ->where('id_curso', $courseId)
                    ->first();
    }

    
}