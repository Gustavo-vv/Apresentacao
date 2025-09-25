<?php
namespace App\koketsu\Controles;

use App\Koketsu\Models\Produtos;
use App\Koketsu\Database\Database;

class ProdutosController {
    public $produtos;
    public $db;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->produtos = new Produtos($this->db);
    
}
// index|
    public function index(){
        $resultado = $this->produtos->buscarProdutos();
        return $resultado;
    }   


// registrar 

// login

// atualizar

// deletar

// chamada de api
}