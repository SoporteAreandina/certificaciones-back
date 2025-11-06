<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RolesModel;


// class UserController extends ResourceController
class UserController extends BaseController
{
    //INSERSIÓN DE USUAIOS  
    public function registerUser()
    {
         // Obtener los datos del POST
        $nombres = $this->request->getPost('nombres');
        $apellidos = $this->request->getPost('apellidos');
        $nro_documento = $this->request->getPost('nro_documento');
        $tipo_documento = $this->request->getPost('tipo_documento');
        $correo = $this->request->getPost('correo');
        $telefono  = $this->request->getPost('telefono');
        // $password = $this->request->getPost('password');

        if (empty($nombres) || empty($apellidos) || empty($nro_documento) || empty($correo)){
            $response = [
                'status' => 'warning',
                'messages' => 'Todos los datos son obligatorios',
                'data' => $this->request->getPost()
            ];
        } else {

            
            // Verificar si el nro_documento ya está en uso 
            $userModel = new UserModel();
            $existingUser = $userModel->withDeleted()->where('nro_documento', $nro_documento)->first();
            // echo $userModel->getLastQuery(); die();
            // print_r($existingUser); die();

            if ($existingUser != null){

                $response = [
                    'status' => 'error',
                    'messages' => 'El numero de documento '.$nro_documento.' ya se encuentra registrado',
                    'data' => []
                ];

            } else {

                // Cifrar la contraseña
                // $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                // Crear un nuevo usuario
                $userData = [
                    'nombres'       => $nombres,
                    'apellidos'     => $apellidos,
                    'nro_documento' => $nro_documento,
                    'tipo_documento' => $tipo_documento,
                    'correo'        => $correo,
                    'telefono'      => $telefono,
                    // 'password'      => $hashedPassword,
                    'registrado'    => 1
                ];

                // Insertar el nuevo usuario
                if ($userModel->insert($userData)){
                    $insertedUserId = $userModel->insertID();


                    
                    $response = [
                        'status' => 'success',
                        'messages' => 'El usuario '.$nro_documento.' se creó correctamente',
                        'data' => [ 'id' => $insertedUserId]
                    ];
                } else {
                    $response = [
                        'status' => 'error',
                        'messages' => 'Registro fallido',
                        'data' => []
                    ];
                }  
            }
        }
        //Respuesta final
        return $this->response->setJSON($response);
    }



    //SERVICIO PARA CONSULTAR TODOS LOS REGISTROS DE USUARIOS.
    public function getAllUsers()
    {
        $userModel = new UserModel();
        $data = $userModel->findAll();

        if (count($data) > 0) {
            $response = [
                'status' => 'ok',
                'messages' => 'Se encontraton '.count($data).' registros',
                'data' => $data
            ];

        } else {
            $response = [
                'status' => 'error',
                'messages' => 'No se encontraron registros de personas',
                'data' => []
            ];
        
        }

        return $this->response->setJSON($response); 
    }

    function encript($x) {
        $key = "!470c186#¡b5d2e46d27fe59119d*d215@!518";
        return md5($key . $x);
    }

    //VALIDACIÓN LOGIN USUARIOS EXTERNOS
    public function login()
    {
        $userModel = new UserModel();
        $request = service('request');

        $data = $request->getJSON(true); // true lo convierte en array
        $correo = $data['email'] ?? null;
        $password = $data['pass'] ?? null;

        $datos = $userModel->where('correo', $correo)->first();
    
        if (!$datos) {
            $dbMoodle = \Config\Database::connect('moodleDB');
            $username = strtok($correo, '@');
            
            // Realizar consulta a la tabla mdl_user de Moodle
            $query = $dbMoodle->query("SELECT id, username, email, firstname, lastname, idnumber , password
                                       FROM mdl_user 
                                       WHERE username = ?", [$username]);
            
            $result = $query->getResult();
            
            // Comprobar si se encontró algún resultado
            if (!empty($result)) {
                // Accede al primer objeto dentro del resultado
                $user = $result[0];
                if (password_verify($password, $user->password)) {

    
                    $data = [
                        'nombres'   => $user->firstname,
                        'apellidos' => $user->lastname,
                        'nro_documento' => $user->idnumber,
                        'password' => $user->password,
                        'correo'     => $user->email,
                        'id_rol'    => 2,
                        'estado'    => 1,
                        'registrado'  => $user->id,
                    ];
        
                    if ($userModel->insert($data)) {
                        $response = [
                            'status'   => 'success',
                            'messages' => 'Usuario registrado',
                            'data'     => $data,
                        ];
                    } else {
                        $response = [
                            'status'   => 'error',
                            'messages' => 'No se pudo registrar el usuario',
                            'data'     => [],
                        ];
                    }
                } else {
                    $response = [
                       'status'   => 'error',
                       'messages' => 'Contraseña incorrecta',
                        'data'     => [],
                    ];
                }
            } else {
                $response = [
                    'status'   => 'error',
                    'messages' => 'Usuario no encontrado en Moodle',
                    'data'     => [],
                ];
            }
    
            return $this->response->setJSON($response);
        } else {

            if (password_verify($password, $datos['password'])) {
                
                $response = [
                    'status'   => 'success',
                    'messages' => 'Usuario registrado en Moodle',
                    'data'     => $datos,
                ];
        
                return $this->response->setJSON($response);
            } else {
                $response = [
                   'status'   => 'error',
                   'messages' => 'Contraseña incorrecta',
                    'data'     => [],
                ];

                return $this->response->setJSON($response);
            }
        }
    }


    public function getAllRoles(){

        $rolesModel = new RolesModel();

        $roles = $rolesModel->findAll();

        return $this->response->setJSON(['status' => 'success', 'message' => 'Consulta exitosa', 'data' => $roles]);

    }

    public function update($id) {

        $model = new UserModel();
        $data = $this->request->getPost();

        if ($data['us_password'] == '') {
            unset($data['us_password']);
        } else {
            $hashedPassword = password_hash($data['us_password'], PASSWORD_BCRYPT);
            $data['us_password'] = $hashedPassword;
        }

        $data['registrado'] = 1;
        

        if ($model->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro actualizado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

    public function delete($id)
    {
        $model = new UserModel();

        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registro eliminado con éxito']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => $model->errors()]);
        }
    }

    // consultar usuario por email 
    public function getUserEmail()
    {
        // Obtener los datos del POST
        $correo = $this->request->getPost('correo');

        // Obtener el usuario por su correo
        $userModel = new UserModel();
        $user = $userModel->where('correo', $correo)->first();

        if ($user !== null) {
            
            $response = [
                'status' => 'success',
                'messages' => 'Usuario encontrado',
                'data' => $user
            ];

        } else {
            $response = [
                'status' => 'error',
                'messages' => 'Usuario no encontrado',
                'data' => []
            ];
        }
    
        // Respuesta final
        return $this->response->setJSON($response);
    }

    // consultar usuario por documento 
    public function getUserDocumento()
    {
        // Obtener los datos del POST
        $documento = $this->request->getPost('nro_documento');

        // Obtener el usuario por su correo
        $userModel = new UserModel();
        $user = $userModel->where('nro_documento', $documento)->first();

        if ($user !== null) {
            
            $response = [
                'status' => 'success',
                'messages' => 'Usuario encontrado',
                'data' => $user
            ];

        } else {
            $response = [
                'status' => 'error',
                'messages' => 'Usuario no encontrado',
                'data' => []
            ];
        }
    
        // Respuesta final
        return $this->response->setJSON($response);
    }

    
}


