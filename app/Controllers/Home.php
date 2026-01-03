<?php namespace App\Controllers;

use App\Models\ProductosModel;
use App\Models\ClientesModel;
use App\Models\VentasModel;

class Home extends BaseController {
    
    public function index() {
        if (!session()->get('is_logged')) return redirect()->to(base_url('/'));

        $prodModel = new ProductosModel();
        $cliModel = new ClientesModel();
        $ventasModel = new VentasModel();

        // Obtenemos los totales
        $data['totalProductos'] = $prodModel->countAll();
        $data['totalClientes']  = $cliModel->countAll();
        $data['totalVentas']    = $ventasModel->countAll();
        
        // Sumamos todo el dinero recaudado en las ventas
        $query = $ventasModel->selectSum('total')->get();
        $resultado = $query->getRow();
        $data['ganancias'] = $resultado->total ?? 0;

        return view('dashboard', $data);
    }
}