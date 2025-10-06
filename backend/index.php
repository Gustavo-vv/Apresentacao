<?php
namespace App\Koketsu;
require_once __DIR__ . '/../vendor/autoload.php';
  if(!isset($_SESSION)){
            session_start();
        }
use App\Koketsu\Rotas\Rotas;

$rotas = [ 
            "GET" => [
        // o caminho da URL    o nome do controlle e o metodo do controle 
        //Itens pedidos
        "/backend/itenspedidos" => "ItensPedidosController@index",
        "/backend/itenspedidos/criar" => "ItensPedidosController@viewCriarItemPedido",
        "/backend/itenspedidos/listar" => "ItensPedidosController@viewListarItemPedido",
        "/backend/itenspedidos/editar" => "ItensPedidosController@viewEditarItemPedido",
        "/backend/itenspedidos/excluir" => "ItensPedidosController@viewExcluirItemPedido",
        //Pedidos
        "/backend/pedido" => "PedidosController@index",
        "/backend/pedido/criar" => "PedidosController@viewCriarPedido",
        "/backend/pedido/listar" => "PedidosController@viewListarPedido",
        "/backend/pedido/editar" => "PedidosController@viewEditarPedido",
        "/backend/pedido/excluir" => "PedidosController@viewExcluirPedido",
        //Produtos
        "/backend/produto" => "ProdutosController@index",
        "/backend/produto/criar" => "ProdutosController@viewCriarProdutos",
        "/backend/produto/listar" => "ProdutosController@viewListarProdutos",
        "/backend/produto/editar" => "ProdutosController@viewEditarProdutos",
        "/backend/produto/excluir" => "ProdutosController@viewExcluirProdutos",
    ],
    "POST" => [
        //itens pedidos
       "/backend/itenspedidos/salvar" => "ItensPedidosController@salvarItemPedido",
       "/backend/itenspedidos/atualizar" => "ItensPedidosController@atualizarItemPedido",
       "/backend/itenspedidos/deletar" => "ItensPedidosController@deletarItemPedido",
       //Pedidos
         "/backend/pedido/salvar" => "PedidosController@salvarPedido",
       "/backend/pedido/atualizar" => "PedidosController@atualizarPedido",
       "/backend/pedido/deletar" => "PedidosController@deletarPedido",
       //produtos
        "/backend/produto/salvar" => "ProdutosController@salvarProduto",
       "/backend/produto/atualizar" => "ProdutosController@atualizarProduto",
       "/backend/produto/deletar" => "ProdutosController@deletarProduto",

            ]
        ];

$metodohttp = $_SERVER ["REQUEST_METHOD"];
$rota = $_SERVER ["REQUEST_URI"];
// var_dump(array_key_exists($rota, $rotas[$metodohttp]));
// var_dump($rota);
if(!array_key_exists($rota, $rotas[$metodohttp])){
    die("b");
    http_response_code(404);
    echo "Pagina não encontrada";
    exit;
}

$partes = explode("@", $rotas[$metodohttp][$rota]);

$nomeController = $partes[0];

$metodoController = $partes[1];
$nomeCompletoController = "App\\Koketsu\\Controles\\". $nomeController;

if(!class_exists($nomeCompletoController)){
    http_response_code(500);
    echo "O controlador não encontrado";
    exit;
}

$controller = new $nomeCompletoController();
$controller ->$metodoController();