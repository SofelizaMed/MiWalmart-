<?php
namespace App\Controllers;

use App\Models\Clientes;
use CodeIgniter\Controller;

class ClientesController extends BaseController {

    // Mostrar todos los clientes
    public function verClientes() {
        $cliente = new Clientes();
        $datos['clientes'] = $cliente->findAll();
        return view('Registro_de_clientes', $datos);
    }

    // Mostrar formulario para nuevo cliente
    public function formularioNuevoCliente() {
        return view('Formulario_nuevo_cliente');
    }

    // Guardar nuevo cliente
    public function guardarCliente() {
        $nombre = $this->request->getVar('txt_nombre');
        $email = $this->request->getVar('txt_email');
        $phone = $this->request->getVar('txt_phone');
        $address = $this->request->getVar('txt_address');

        $cliente = new Clientes();
        $datos = [
            'name' => $nombre,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $cliente->insert($datos);
        return $this->verClientes();
    }

    // Eliminar cliente
    public function eliminarCliente($id = null) {
        $cliente = new Clientes();
        $cliente->delete($id);
        return redirect()->to('clientes')->with('mensaje', 'Cliente eliminado correctamente');
    }

    // Localizar cliente para editar
    public function localizarCliente($id = null) {
        $modelo = new Clientes();
        $datos['cliente'] = $modelo->where('id', $id)->first();
        return view('Formulario_cliente', $datos);
    }

    // Modificar cliente
    public function modificarCliente() {
        $id = $this->request->getVar('txt_id');
        $nombre = $this->request->getVar('txt_nombre');
        $email = $this->request->getVar('txt_email');
        $phone = $this->request->getVar('txt_phone');
        $address = $this->request->getVar('txt_address');

        $cliente = new Clientes();
        $datos = [
            'name' => $nombre,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
        ];
        $cliente->update($id, $datos);
        return $this->verClientes();
    }

    // Buscar cliente por nombre, correo o teléfono
    public function buscarCliente() {
        $query = $this->request->getGet('query');

        $modelo = new Clientes();
        $datos['clientes'] = $modelo
            ->like('name', $query)
            ->orLike('email', $query)
            ->orLike('phone', $query)
            ->findAll();

        return view('Registro_de_clientes', $datos);
    }
}

