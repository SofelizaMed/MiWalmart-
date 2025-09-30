<?php
namespace App\Controllers;

use App\Models\Ventas;
use App\Models\Clientes;
use CodeIgniter\Controller;

class VentasController extends BaseController {

    // Mostrar todas las ventas
    public function verVentas() {
        $venta = new Ventas();
        $datosBD['ventas'] = $venta->findAll();

        // También puedes cargar los clientes si quieres mostrar el nombre en vez del ID
        $cliente = new Clientes();
        $datosBD['clientes'] = $cliente->findAll();

        return view('Registro_de_ventas', $datosBD);
    }

    // Mostrar formulario para nueva venta
    public function formularioNuevaVenta() {
        $cliente = new Clientes();
        $datos['clientes'] = $cliente->findAll(); // Para llenar el select de cliente
        return view('Formulario_nueva_venta', $datos);
    }

    // Guardar nueva venta
    public function guardarVenta() {
        $user_id = $this->request->getVar('txt_user_id');
        $customer_id = $this->request->getVar('txt_customer_id');
        $sale_date = $this->request->getVar('txt_sale_date');
        $status = $this->request->getVar('txt_status');
        $total = $this->request->getVar('txt_total');

        $venta = new Ventas();
        $datos = [
            'user_id' => $user_id,
            'customer_id' => $customer_id,
            'sale_date' => $sale_date,
            'status' => $status,
            'total' => $total
        ];
        $venta->insert($datos);
        return $this->verVentas();
    }

    // Eliminar venta
    public function eliminarVenta($id = null) {
        $venta = new Ventas();
        $venta->delete($id);
        return redirect()->to('ventas')->with('mensaje', 'Venta eliminada correctamente');
    }

    // Localizar venta para editar
    public function localizarVenta($id = null) {
        $modelo = new Ventas();
        $datos['venta'] = $modelo->where('id', $id)->first();

        $cliente = new Clientes();
        $datos['clientes'] = $cliente->findAll();

        return view('Formulario_venta', $datos);
    }

    // Modificar venta
    public function modificarVenta() {
        $id = $this->request->getVar('txt_id');
        $user_id = $this->request->getVar('txt_user_id');
        $customer_id = $this->request->getVar('txt_customer_id');
        $sale_date = $this->request->getVar('txt_sale_date');
        $status = $this->request->getVar('txt_status');
        $total = $this->request->getVar('txt_total');

        $venta = new Ventas();
        $datos = [
            'user_id' => $user_id,
            'customer_id' => $customer_id,
            'sale_date' => $sale_date,
            'status' => $status,
            'total' => $total
        ];
        $venta->update($id, $datos);
        return $this->verVentas();
    }

    // Buscar ventas por estado o total
    public function buscarVenta() {
        $query = $this->request->getGet('query');

        $modelo = new Ventas();
        $datos['ventas'] = $modelo
            ->like('status', $query)
            ->orLike('total', $query)
            ->findAll();

        $cliente = new Clientes();
        $datos['clientes'] = $cliente->findAll();

        return view('Registro_de_ventas', $datos);
    }
}