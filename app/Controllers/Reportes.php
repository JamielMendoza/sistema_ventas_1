<?php namespace App\Controllers;

// Importamos la librería
require_once APPPATH . 'ThirdParty/fpdf/fpdf.php';

class Reportes extends BaseController {

    public function pdf() {
        // 1. LIMPIEZA TOTAL DE BÚFER: Esto quita el error de "No se pudo cargar"
        while (ob_get_level()) {
            ob_end_clean();
        }

        $db = \Config\Database::connect();
        $ventas = $db->table('ventas v')
            ->select('v.id, v.fecha, c.nombre as cliente, v.total')
            ->join('clientes c', 'c.id = v.id_cliente')
            ->get()->getResultArray();

        // 2. Crear PDF
        $pdf = new \FPDF();
        $pdf->AddPage();
        
        // --- ATENCIÓN AQUÍ ---
        // Usamos 'Helvetica' o 'Courier' SIN la 'B' de bold al inicio.
        // Las versiones normales están integradas en el exe y no piden archivos externos.
        $pdf->SetFont('Helvetica', '', 14); 
        $pdf->Cell(0, 10, 'REPORTE DE VENTAS - SISTEMA', 0, 1, 'C');
        $pdf->Ln(10);

        // Encabezados de tabla
        $pdf->SetFont('Helvetica', '', 10); // Sin negrita para no llamar a helveticab.php
        $pdf->SetFillColor(200, 200, 200);
        $pdf->Cell(20, 10, 'ID', 1, 0, 'C', true);
        $pdf->Cell(50, 10, 'Fecha', 1, 0, 'C', true);
        $pdf->Cell(80, 10, 'Cliente', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Total', 1, 1, 'C', true);

        // Datos
        foreach ($ventas as $v) {
            $pdf->Cell(20, 10, $v['id'], 1, 0, 'C');
            $pdf->Cell(50, 10, $v['fecha'], 1, 0, 'C');
            // Limpiamos el texto para evitar errores de tildes
            $nombre = iconv('UTF-8', 'windows-1252', $v['cliente']);
            $pdf->Cell(80, 10, substr($nombre, 0, 30), 1);
            $pdf->Cell(30, 10, 'S/. ' . number_format($v['total'], 2), 1, 1, 'R');
        }

        // 3. Salida forzada
        $this->response->setHeader('Content-Type', 'application/pdf');
        $pdf->Output('I', 'Reporte.pdf'); // 'I' lo abre en el navegador
        exit();
    }

    public function excel() {
        // Tu código de Excel se queda igual porque ya te funciona
        $db = \Config\Database::connect();
        $ventas = $db->table('ventas v')
            ->select('v.id, v.fecha, c.nombre as cliente, v.total')
            ->join('clientes c', 'c.id = v.id_cliente')
            ->get()->getResultArray();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=ventas.xls");
        
        echo "<table border='1'><tr><th>ID</th><th>Fecha</th><th>Cliente</th><th>Total</th></tr>";
        foreach ($ventas as $v) {
            echo "<tr><td>{$v['id']}</td><td>{$v['fecha']}</td><td>{$v['cliente']}</td><td>{$v['total']}</td></tr>";
        }
        echo "</table>";
    }
}