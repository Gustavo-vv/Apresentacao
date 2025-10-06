<?php

namespace App\Koketsu\Rotas;

class Rotas
{
    public static function get()
    {
        var_dump("teste");
        return [ 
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
    }
}
