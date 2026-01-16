<?php

namespace App\Controllers;

use App\Models\Patient;
use App\Models\Departamento;
use App\Models\Municipio;
use App\Models\TipoDocumento;
use App\Models\Genero;

class PatientController {
    
    // Auth check helper
    private function checkAuth() {
        // Uncomment to enforce auth
        // return UserController::validateToken();
        // handling mock auth for now or relying on client to send token
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5; // Items per page
        $offset = ($page - 1) * $limit;
        $search = $_GET['q'] ?? '';

        $patientModel = new Patient();
        $patients = $patientModel->all($limit, $offset, $search);
        $total = $patientModel->count($search);
        
        echo json_encode([
            'data' => $patients,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'pages' => ceil($total / $limit),
                'limit' => $limit
            ]
        ]);
    }

    public function show($id) {
        $patientModel = new Patient();
        $patient = $patientModel->find($id);
        
        if ($patient) {
            echo json_encode($patient);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Patient not found']);
        }
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Simple validation
        if (!$this->validate($data)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input']);
            return;
        }

        $patientModel = new Patient();
        try {
            if ($patientModel->create($data)) {
                 http_response_code(201);
                 echo json_encode(['message' => 'Patient created successfully']);
            } else {
                 throw new \Exception("Failed to create");
            }
        } catch (\PDOException $e) {
             http_response_code(500);
             echo json_encode(['error' => 'Database error', 'details' => $e->getMessage()]);
        }
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!$this->validate($data)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input']);
            return;
        }

        $patientModel = new Patient();
        try {
            if ($patientModel->update($id, $data)) {
                 echo json_encode(['message' => 'Patient updated successfully']);
            } else {
                 throw new \Exception("Failed to update");
            }
        } catch (\PDOException $e) {
             http_response_code(500);
             echo json_encode(['error' => 'Database error', 'details' => $e->getMessage()]);
        }
    }
    
    public function delete($id) {
        $patientModel = new Patient();
        if ($patientModel->delete($id)) {
            echo json_encode(['message' => 'Patient deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Could not delete patient']);
        }
    }

    // Aux endpoints for dropdowns
    public function getResources() {
        echo json_encode([
            'departamentos' => (new Departamento())->all(),
            'tipos_documento' => (new TipoDocumento())->all(),
            'generos' => (new Genero())->all()
        ]);
    }

    public function getMunicipios($deptId) {
        echo json_encode((new Municipio())->getByDepartamento($deptId));
    }

    private function validate($data) {
        $required = ['tipo_documento_id', 'numero_documento', 'nombre1', 'apellido1', 'genero_id', 'departamento_id', 'municipio_id', 'correo'];
        foreach ($required as $field) {
            if (empty($data[$field])) return false;
        }
        if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) return false;
        return true;
    }
}
