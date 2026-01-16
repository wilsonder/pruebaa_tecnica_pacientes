<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Patient extends Model {
    protected $table = 'pacientes';

    public function all($limit = 10, $offset = 0, $search = '') {
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($search)) {
            $sql .= " WHERE nombre1 LIKE :s1 OR nombre2 LIKE :s2 OR apellido1 LIKE :s3 OR apellido2 LIKE :s4 OR numero_documento LIKE :s5 OR correo LIKE :s6";
        }
        
        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        if (!empty($search)) {
            $term = "%$search%";
            for ($i = 1; $i <= 6; $i++) {
                $stmt->bindValue(":s$i", $term);
            }
        }
        
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count($search = '') {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if (!empty($search)) {
            $sql .= " WHERE nombre1 LIKE :s1 OR nombre2 LIKE :s2 OR apellido1 LIKE :s3 OR apellido2 LIKE :s4 OR numero_documento LIKE :s5 OR correo LIKE :s6";
        }
        
        $stmt = $this->db->prepare($sql);
        
        if (!empty($search)) {
            $term = "%$search%";
            for ($i = 1; $i <= 6; $i++) {
                $stmt->bindValue(":s$i", $term);
            }
        }
        
        $stmt->execute();
        
        return $stmt->fetch()['total'];
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (tipo_documento_id, numero_documento, nombre1, nombre2, apellido1, apellido2, genero_id, departamento_id, municipio_id, correo, foto) 
                VALUES 
                (:tipo_doc, :num_doc, :nom1, :nom2, :ape1, :ape2, :gen, :dept, :mun, :email, :foto)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'tipo_doc' => $data['tipo_documento_id'],
            'num_doc' => $data['numero_documento'],
            'nom1' => $data['nombre1'],
            'nom2' => $data['nombre2'] ?? null,
            'ape1' => $data['apellido1'],
            'ape2' => $data['apellido2'] ?? null,
            'gen' => $data['genero_id'],
            'dept' => $data['departamento_id'],
            'mun' => $data['municipio_id'],
            'email' => $data['correo'],
            'foto' => $data['foto'] ?? null
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET 
                tipo_documento_id = :tipo_doc, 
                numero_documento = :num_doc, 
                nombre1 = :nom1, 
                nombre2 = :nom2, 
                apellido1 = :ape1, 
                apellido2 = :ape2, 
                genero_id = :gen, 
                departamento_id = :dept, 
                municipio_id = :mun, 
                correo = :email";
        
        // Only update photo if provided
        if (isset($data['foto'])) {
             $sql .= ", foto = :foto";
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        
        $params = [
            'tipo_doc' => $data['tipo_documento_id'],
            'num_doc' => $data['numero_documento'],
            'nom1' => $data['nombre1'],
            'nom2' => $data['nombre2'] ?? null,
            'ape1' => $data['apellido1'],
            'ape2' => $data['apellido2'] ?? null,
            'gen' => $data['genero_id'],
            'dept' => $data['departamento_id'],
            'mun' => $data['municipio_id'],
            'email' => $data['correo'],
            'id' => $id
        ];

        if (isset($data['foto'])) {
            $params['foto'] = $data['foto'];
        }

        return $stmt->execute($params);
    }
}
