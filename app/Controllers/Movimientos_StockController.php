<?php
namespace App\Controllers;

use App\Models\MovimientosStock;
use CodeIgniter\Controller;

class MovimientosStockController extends BaseController {

    // Mostrar todos los movimientos
    public function verMovimientos() {
        $movimiento = new MovimientosStock();
        $datos['movimientos'] = $movimiento->findAll();
        return view('Registro_de_movimientos', $datos);
    }

    // Mostrar formulario para nuevo movimiento
    public function formularioNuevoMovimiento() {
        return view('Formulario_nuevo_movimiento');
    }

    // Guardar nuevo movimiento
    public function guardarMovimiento() {
        $product_id = $this->request->getVar('txt_product_id');
        $movement_date = $this->request->getVar('txt_movement_date');
        $reason = $this->request->getVar('txt_reason');
        $qty_change = $this->request->getVar('txt_qty_change');
        $ref_type = $this->request->getVar('txt_ref_type');
        $ref_id = $this->request->getVar('txt_ref_id');
        $note = $this->request->getVar('txt_note');

        $movimiento = new MovimientosStock();
        $datos = [
            'product_id' => $product_id,
            'movement_date' => $movement_date,
            'reason' => $reason,
            'qty_change' => $qty_change,
            'ref_type' => $ref_type,
            'ref_id' => $ref_id,
            'note' => $note
        ];
        $movimiento->insert($datos);
        return $this->verMovimientos();
    }

    // Eliminar movimiento
    public function eliminarMovimiento($id = null) {
        $movimiento = new MovimientosStock();
        $movimiento->delete($id);
        return redirect()->to('movimientos')->with('mensaje', 'Movimiento eliminado correctamente');
    }

    // Localizar movimiento para editar
    public function localizarMovimiento($id = null) {
        $modelo = new MovimientosStock();
        $datos['movimiento'] = $modelo->where('id', $id)->first();
        return view('Formulario_movimiento', $datos);
    }

    // Modificar movimiento
    public function modificarMovimiento() {
        $id = $this->request->getVar('txt_id');
        $product_id = $this->request->getVar('txt_product_id');
        $movement_date = $this->request->getVar('txt_movement_date');
        $reason = $this->request->getVar('txt_reason');
        $qty_change = $this->request->getVar('txt_qty_change');
        $ref_type = $this->request->getVar('txt_ref_type');
        $ref_id = $this->request->getVar('txt_ref_id');
        $note = $this->request->getVar('txt_note');

        $movimiento = new MovimientosStock();
        $datos = [
            'product_id' => $product_id,
            'movement_date' => $movement_date,
            'reason' => $reason,
            'qty_change' => $qty_change,
            'ref_type' => $ref_type,
            'ref_id' => $ref_id,
            'note' => $note
        ];
        $movimiento->update($id, $datos);
        return $this->verMovimientos();
    }

    // Buscar movimiento por razón o nota
    public function buscarMovimiento() {
        $query = $this->request->getGet('query');

        $modelo = new MovimientosStock();
        $datos['movimientos'] = $modelo
            ->like('reason', $query)
            ->orLike('note', $query)
            ->findAll();

        return view('Registro_de_movimientos', $datos);
    }
}