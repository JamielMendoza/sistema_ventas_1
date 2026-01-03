<?php namespace App\Controllers;

use App\Models\VentasModel;
use App\Models\DetalleVentaModel;
use App\Models\ProductosModel;
use App\Models\ClientesModel;

class Ventas extends BaseController {
    
    public function index() {
        $prodModel = new ProductosModel();
        $cliModel = new ClientesModel();
        $data['productos'] = $prodModel->where('stock >', 0)->findAll();
        $data['clientes']  = $cliModel->findAll();
        return view('ventas/nueva', $data);
    }

    public function guardar() {
        $id_producto = $this->request->getPost('id_producto');
        $id_cliente  = $this->request->getPost('id_cliente');
        $cantidad    = $this->request->getPost('cantidad');

        $prodModel = new ProductosModel();
        $ventasModel = new VentasModel();
        $detalleModel = new DetalleVentaModel();

        // 1. Obtener datos del producto para el precio y total
        $producto = $prodModel->find($id_producto);
        $total = $producto['precio_venta'] * $cantidad;

        // 2. Registrar la Venta General
        $id_venta = $ventasModel->insert([
            'id_cliente' => $id_cliente,
            'total'      => $total
        ]);

        // 3. Registrar el Detalle
        $detalleModel->insert([
            'id_venta'    => $id_venta,
            'id_producto' => $id_producto,
            'cantidad'    => $cantidad,
            'precio'      => $producto['precio_venta']
        ]);

        // 4. DESCONTAR STOCK (Importante)
        $nuevoStock = $producto['stock'] - $cantidad;
        $prodModel->update($id_producto, ['stock' => $nuevoStock]);

        return redirect()->to(base_url('ventas'))->with('mensaje', 'Venta realizada con éxito');
    }
    public function historial() {
    if (!session()->get('is_logged')) return redirect()->to(base_url('/'));
    
    $db = \Config\Database::connect();
    // Hacemos un JOIN para traer el nombre del cliente en lugar de solo el ID
    $builder = $db->table('ventas v');
    $builder->select('v.*, c.nombre as cliente');
    $builder->join('clientes c', 'c.id = v.id_cliente');
    $builder->orderBy('v.fecha', 'DESC');
    
    $data['ventas'] = $builder->get()->getResultArray();
    
    return view('ventas/historial', $data);
}
}