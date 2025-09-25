<?php
namespace App\koketsu\Controles;

use App\Koketsu\Models\Itens_Pedidos;
use App\Koketsu\Database\Database;

class ItensPedidos {
    public $itenspedidos;
    public $db;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->itenspedidos = new ItensPedidos($this->db);
    
}
// index|
    public function index(){
        $resultado = $this->itenspedidos->buscarItensPedidos();
        return $resultado;
    }   


// registrar 

// login

// atualizar

// deletar

// chamada de api
}