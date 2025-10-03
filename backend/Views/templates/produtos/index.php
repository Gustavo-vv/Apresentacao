<div>Sou o index</div>

<?php foreach ($produtos as $produtos): ?>
    <p><?= $produtos['id_produto'] ?></p>
    <p><?= $produtos['nome_produto'] ?></p>
    <p><?= $produtos['descricao_produto'] ?></p>
    <p><?= $produtos['preco_produto'] ?></p>
    <p><?= $produtos['estoque_produto'] ?></p>
    <p><?= $produtos['imagem_produto'] ?></p>
    <p><?= $produtos['id_categoria'] ?></p>
    <p><?= $produtos['criado_em'] ?></p>
    <p><?= $produtos['atualizado_em'] ?></p>
    <p><?= $produtos['excluido_em'] ?></p>
<?php endforeach; ?>
