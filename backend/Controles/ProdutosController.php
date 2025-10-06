<?php
namespace App\Koketsu\Controles;

use App\Koketsu\Models\Produtos;
use App\Koketsu\Database\Database;
use App\Koketsu\Core\View;
use App\Koketsu\Core\Redirect;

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

  public function viewlistarProduto(){
        $dados = $this->produtos->buscarProdutos();
        view::render("produto/index",["produto" => $dados]);
    }

     public function viewCriarProduto(){
         view::render("produto/create");
    }
    public function viewEditarProduto(){
         view::render("produto/edit");
    }

    public function viewexcluirProduto(){
         view::render("produto/delete");
    }

    public function atualizarUsuario(){
        echo "Atualizar usuario";
    }
    public function deletarUsuario(){
        echo "Deletar usuario";
    }  

}
