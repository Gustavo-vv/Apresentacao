<?php
namespace App\Koketsu\Controles;

use App\Koketsu\Models\ItensPedidos;
use App\Koketsu\Database\Database;
use App\Koketsu\Core\View;
use App\Koketsu\Core\Redirect;

class ItensPedidosController {
    public $itenspedidos;
    public $db;
  public function __construct() {
    $this->db = Database::getInstance();
    $this->itenspedidos = new ItensPedidos($this->db);
}
    

// index|

    public function index(){
     $resultado = $this->itenspedidos->buscaritenspedidos();
       var_dump($resultado);
    }   
     public function viewListarItemPedido(){
        $dados = $this->itenspedidos->buscarItensPedidos();
        // view::render("itenspedidos/index",["itenspedidos" => $dados]);
        var_dump("teste");
    }

     public function viewCriarItemPedido(){
         view::render("itenspedidos/create");
    }
    public function viewEditarItemPedido(){
         view::render("itenspedidos/edit");
    }

    public function viewexcluirItemPedido(){
         view::render("itenspedidos/delete");
    }
 public function atualizarUsuario(){
        echo "Atualizar usuario";
    }
    public function deletarUsuario(){
        echo "Deletar usuario";
    }  

}