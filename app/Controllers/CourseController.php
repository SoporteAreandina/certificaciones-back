<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CursosModel;
use APP\Models\CourseMoodleModel;
use CodeIgniter\HTTP\ResponseInterface;

class CourseController extends BaseController
{
    public function index()
    {
        $model = new CursosModel();
        $datos = $model->findAll();

        return $this->response->setJSON(['status' => 'success', 'data' => $datos]);
    }

    public function show($id)
    {
        $model = new CursosModel();
        $datos = $model->find($id);

        if ($datos) {
            return $this->response->setJSON(['status' => 'success', 'data' => $datos]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Registro no encontrado'], 404);
        }
    }

    public function create()
    {
        $model = new CursosModel();
        $data = $this->request->getPost();

        if ($model->insert($data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro creado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

    public function update($id)
    {
        $model = new CursosModel();
        $data = $this->request->getPost();

        if ($model->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro actualizado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

    public function delete($id)
    {
        $model = new CursosModel();

        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro eliminado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

}
