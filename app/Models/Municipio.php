<?php

namespace App\Models;

use App\Core\Model;

class Municipio extends Model {
    protected $table = 'municipios';
    
    public function getByDepartamento($deptId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE departamento_id = :id");
        $stmt->execute(['id' => $deptId]);
        return $stmt->fetchAll();
    }
}
