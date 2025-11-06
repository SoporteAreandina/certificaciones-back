<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersMoodleModel extends Model
{
    protected $DBGroup = 'moodleDB'; // Aquí le dices que use la otra base de datos
    protected $table = 'mdl_user';
}