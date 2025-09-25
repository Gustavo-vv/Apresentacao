<?php
namespace App\koketsu\Controles;

use App\Koketsu\Models\Pedidos;
use App\Koketsu\Database\Database;

class PedidosController {
    public $pedidos;
    public $db;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->pedidos = new Pedidos($this->db);
    
}
// index|
    public function index(){
        $resultado = $this->pedidos->buscarPedidos();
        return $resultado;
    }   


// registrar 

// login

// atualizar

// deletar

// chamada de api
}