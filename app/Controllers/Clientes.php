<?php 
namespace App\Controllers;
use App\Models\ClientesModel;

class Clientes extends BaseController {
    
    public function index() {
        if (!session()->get('is_logged')) return redirect()->to(base_url('/'));
        $model = new ClientesModel();
        $data['clientes'] = $model->findAll();
        return view('clientes/listado', $data);
    }

    public function guardar() {
        $model = new ClientesModel();
        $data = [
            'nombre'    => $this->request->getPost('nombre'),
            'documento' => $this->request->getPost('documento'),
            'telefono'  => $this->request->getPost('telefono'),
        ];
        $model->insert($data);
        return redirect()->to(base_url('clientes'))->with('mensaje', 'Cliente guardado');
    }

    public function eliminar($id) {
        $model = new ClientesModel();
        $model->delete($id);
        return redirect()->to(base_url('clientes'))->with('mensaje', 'Cliente eliminado');
    }
}