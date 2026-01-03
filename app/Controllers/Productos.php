<?php 
namespace App\Controllers;
use App\Models\ProductosModel;

class Productos extends BaseController {
    
    public function index() {
        if (!session()->get('is_logged')) return redirect()->to(base_url('/'));
        
        $model = new ProductosModel();
        $data['productos'] = $model->findAll(); // Trae todos los productos
        
        return view('productos/listado', $data);
    }

   public function guardar() {
    $model = new ProductosModel();
    $file = $this->request->getFile('imagen');
    $nombreImagen = 'default.png'; 

    if ($file && $file->isValid() && !$file->hasMoved()) {
        // Generamos el nombre
        $nombreImagen = $file->getRandomName();
        
        // Intentamos moverlo. Nota: './' apunta a la carpeta public de CodeIgniter
        if ($file->move('./uploads/productos', $nombreImagen)) {
            // Se movió con éxito
        } else {
            // Esto te dirá el error exacto si falla
            print_r($file->getErrorString()); 
            exit;
        }
    }

    $data = [
        'codigo'       => $this->request->getPost('codigo'),
        'descripcion'  => $this->request->getPost('descripcion'),
        'stock'        => $this->request->getPost('stock'),
        'precio_venta' => $this->request->getPost('precio_venta'),
        'imagen'       => $nombreImagen
    ];

    try {
        $model->insert($data);
    } catch (\Exception $e) {
        // Esto evita que la pantalla naranja te bloquee si el código es duplicado
        return redirect()->back()->with('error', 'El código del producto ya existe');
    }

    return redirect()->to(base_url('productos'));
}    public function eliminar($id) {
        $model = new ProductosModel();
        $model->delete($id);
        return redirect()->to(base_url('productos'))->with('mensaje', 'Producto eliminado');
    }

    public function editar() {
        $model = new ProductosModel();
        $id = $this->request->getPost('id'); // ID oculto que viene del formulario

        $data = [
            'codigo'       => $this->request->getPost('codigo'),
            'descripcion'  => $this->request->getPost('descripcion'),
            'stock'        => $this->request->getPost('stock'),
            'precio_venta' => $this->request->getPost('precio_venta'),
        ];

        $model->update($id, $data);
        return redirect()->to(base_url('productos'))->with('mensaje', 'Producto actualizado correctamente');
    }

}