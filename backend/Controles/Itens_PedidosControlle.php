<?php
namespace App\koketsu\Controles;

use App\Koketsu\Models\ItensPedidos;
use App\Koketsu\Database\Database;

class ItensPedidosController {
    public $itenspedidos;
    public $db;
  public function __construct() {
    $this->db = Database::getInstance();
    $this->itenspedidos = new ItensPedidos($this->db);
}
    

// index|
    public function index(){
        $resultado = $this->itenspedidos->buscarItensPedidos();
        var_dump( $resultado);
    }   

}
// registrar 

// login

// atualizar

// deletar

// chamada de api
