<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EnrollmentModel;
use CodeIgniter\HTTP\ResponseInterface;

class EnrollmentController extends BaseController
{
    public function index()
    {
        $model = new EnrollmentModel();
        $datos = $model->findAll();

        return $this->response->setJSON(['status' => 'success', 'data' => $datos]);
    }

    public function show($id)
    {
        $model = new EnrollmentModel();
        $datos = $model->where('id_usuario', $id)->findAll();

        if ($datos) {
            return $this->response->setJSON(['status' => 'success', 'data' => $datos]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Registro no encontrado'], 404);
        }
    }

    public function create()
    {
        $model = new EnrollmentModel();
        $data = $this->request->getPost();
        
        $user_number_id = $data['id_usuario'];
        $course_number_id = $data['id_curso'];
        $data['estado']= 1;
        
        $role_number_id = 5;

        $existingEnrollment = $model->existsEnrollment($user_number_id, $course_number_id);

        if ($existingEnrollment) {
            //Enviamos SSO
            $data3 = [
                'service' => 'SSO',
                'userUsername' => $data['username']
            ];
            //Execution                        
            $response = json_decode(curlMoodleRestV1($data3));
            $url = $response->loginurl;
            $dataAnswer = [
                'state' => '200',
                'redirect' => $url
            ];
            $finalAnswer = json_encode($dataAnswer);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'El usuario ya está matriculado en este curso.',
                'url' => $finalAnswer
            ]);
        } else {

              if ($model->insert($data)) {
                  
                  $data2 = [
                      'service' => 'createEnrolmentUserMoodle',
                      'roleNuemberId' => $role_number_id,
                      'userNumberId' => $user_number_id,
                      'courseNumberId' => $course_number_id,
                  ];
      
                  $response = json_decode(curlMoodleRestV1($data2));
      
                  $dbMoodle = \Config\Database::connect('moodleDB');
                              
                  // Realizar consulta a la tabla mdl_user de Moodle
                  $query = $dbMoodle->query("SELECT ue.id AS enrolment_id, 
                                             u.id AS user_id, 
                                             u.username, 
                                             c.id AS course_id, 
                                             c.fullname AS course_name, 
                                             e.roleid, 
                                             ue.timecreated AS enrolment_date
                                             FROM mdl_user_enrolments ue
                                             JOIN mdl_enrol e ON ue.enrolid = e.id
                                             JOIN mdl_user u ON ue.userid = u.id
                                             JOIN mdl_course c ON e.courseid = c.id
                                             WHERE u.id = ? AND c.id = ?", [$user_number_id, $course_number_id]);
                  
                  $query = $query->getRowArray();
                  
                  if ($query) {
      
                      //Enviamos SSO
                      $data3 = [
                          'service' => 'SSO',
                          'userUsername' => $data['username']
                      ];
                      //Execution                        
                      $response = json_decode(curlMoodleRestV1($data3));
                      $url = $response->loginurl;
                      $dataAnswer = [
                          'state' => '200',
                          'redirect' => $url
                      ];
                      $finalAnswer = json_encode($dataAnswer);
      
                      //return $this->response->setJSON(['status' => 'success', 'message' => 'Acceso a Moodle'. $finalAnswer]);
                      return $this->response->setJSON([
                        'status' => 'success',
                        'message' => 'Acceso a Moodle',
                        'url' => $finalAnswer
                    ]);
                  } else {
                      return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
                  }
              }
        }
    }

    public function update($id)
    {
        $model = new EnrollmentModel();
        $data = $this->request->getPost();

        if ($model->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro actualizado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

    public function delete($id)
    {
        $model = new EnrollmentModel();

        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro eliminado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

    public function getByUserId($user_id)
    {
        $model = new EnrollmentModel();

        $registros = $model
            ->where('id_usuario', $user_id)
            ->first();

        if ($registros) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Consulta exitosa', 'data' => $registros]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No se encontraron registros para el user_id proporcionado']);
        }
    }

}
