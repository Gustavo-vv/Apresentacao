<?php
namespace App\Koketsu\Controles;

use App\Koketsu\Models\Produtos;
use App\Koketsu\Database\Database;
use App\Koketsu\Core\View;
use App\Koketsu\Core\Redirect;
use App\Koketsu\Core\FileManager;

class ProdutosController {
    public $produtos;
    public $db;
    public $gerenciarImagem;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->produtos = new Produtos($this->db);
        $this->gerenciarImagem = new FileManager('upload');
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
    public function viewEditarProduto(int $id){
           $dados = $this->produtos->buscarProdutoPorId($id);
       var_dump($dados);
    //    foreach($dados as $produtos){
    //     $dados = $produtos;
    // }
         View::render('produto/edit', ['produto' => $dados]);
    }

    public function viewexcluirProduto(){
         view::render("produto/delete");
    }

    public function atualizarProdutos(){
        echo "Atualizar usuario";
    }
    public function deletarUsuario(){
        echo "Deletar usuario";
    }  
     public function relatorioProduto($id, $data1, $data2){
        View::render("produto/relatorio",
        ["id"=> $id, "data1"=> $data1, "data2"=> $data2]);
    }

    public function salvarProduto(){
        if(!empty($erros)){
            Redirect::redirecionarComMensagem("produtos/criar", "error", implode("<br>", $erros));
        }
        $imagem = $this->gerenciarImagem->salvarArquivo($_FILES['imagem'],'produtos');
        if($this->produtos->inserirProduto(
        $_POST = ["nome_produtos"],
        $_POST = ["email_produtos"],
        $_POST = ["senha_produtos"],
        $_POST = ["tipo_produtos"],
        "Ativo",
        $imagem
        )){
            Redirect::redirecionarComMensagem("produto/listar", "success", "Usuário criado com sucesso.");
        } else {
            Redirect::redirecionarComMensagem("produto/criar", "error", "Erro ao criar usuário.");
        }
    }
}
