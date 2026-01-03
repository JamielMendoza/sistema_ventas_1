<?php namespace App\Controllers;

use App\Models\UsuariosModel;

class Usuarios extends BaseController {
    
    public function index() {
        if (!session()->get('is_logged')) return redirect()->to(base_url('/'));
        
        $model = new UsuariosModel();
        $data['usuarios'] = $model->findAll();
        
        return view('usuarios/listado', $data);
    }

    public function guardar() {
        $model = new UsuariosModel();
        $data = [
            'nombre'  => $this->request->getPost('nombre'),
            'usuario' => $this->request->getPost('usuario'),
            'password' => $this->request->getPost('clave'), // Texto plano como acordamos
            'hobby'     => $this->request->getPost('hobby')
        ];
        $model->insert($data);
        return redirect()->to(base_url('usuarios'))->with('mensaje', 'Usuario creado correctamente');
    }

    public function eliminar($id) {
        $model = new UsuariosModel();
        // Evitar que el usuario se elimine a sí mismo
        if (session()->get('id') == $id) {
            return redirect()->to(base_url('usuarios'))->with('error', 'No puedes eliminarte a ti mismo');
        }
        $model->delete($id);
        return redirect()->to(base_url('usuarios'))->with('mensaje', 'Usuario eliminado');
    }
}