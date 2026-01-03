<?php 
namespace App\Controllers;
use App\Models\UsuariosModel;

class Login extends BaseController {
    
    public function index() {
        return view('login');
    }

    public function autenticar() {
    $usuario = $this->request->getPost('usuario');
    $password = $this->request->getPost('password');

    $userModel = new \App\Models\UsuariosModel();
    // Buscamos usuario y contraseña exactos
    $user = $userModel->where('usuario', $usuario)
                      ->where('password', $password)
                      ->first();

    if ($user) {
        session()->set([
            'id_usuario' => $user['id'],
            'nombre'     => $user['nombre'],
            'is_logged'  => true
        ]);
        return redirect()->to(base_url('dashboard'));
    } else {
        return redirect()->back()->with('error', 'Usuario o clave incorrectos');
    }
}

   public function salir() 
{
    $session = session();
    $session->destroy(); // Elimina toda la sesión del servidor
    return redirect()->to(base_url('/')); // Redirige al login
}
}