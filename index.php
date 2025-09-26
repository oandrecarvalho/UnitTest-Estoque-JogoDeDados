<?php
require_once 'src/JogoDeDados.php';
require_once 'src/Estoque.php';


echo "========================================================\n";
echo "DEMONSTRAÇÃO DA CLASSE JOGODEDADOS\n";
echo "========================================================\n";


// Cria um dado de 6 lados
try {
    $dado = new JogoDeDados(6);
    $dado->jogar();
    $dado->jogar();
    $dado->jogar();

    echo "Status: Dado de " . 6 . " lados criado.\n";
    echo "Resultado da última jogada: " . $dado->jogar() . "\n";
    echo "Histórico de transações:\n";
    print_r($dado->getHistorico());

} catch (InvalidArgumentException $e) {
    echo "Erro de Configuração do Dado: " . $e->getMessage() . "\n";
}

// Demonstração de Cenário de Erro
echo "\n--- Teste de Erro: Criar Dado com 1 lado (Inválido) ---\n";
try {
    $dadoInvalido = new JogoDeDados(1);
} catch (InvalidArgumentException $e) {
    echo "Sucesso: Exceção capturada! Mensagem: " . $e->getMessage() . "\n";
}


echo "\n========================================================\n";
echo "DEMONSTRAÇÃO DA CLASSE ESTOQUE\n";
echo "========================================================\n";



$estoque = new Estoque();

// Adicionar Produtos
$estoque->adicionarProduto('Teclado', 50);
echo "Adicionado 50 unidades de Teclado.\n";

$estoque->adicionarProduto('Mouse', 10);
echo "Adicionado 10 unidades de Mouse.\n";

// Somar Produto Existente
$estoque->adicionarProduto('Teclado', 20);
echo "Adicionado mais 20 unidades de Teclado. Total: " . $estoque->consultarEstoque('Teclado') . "\n";

// Remover Produto
try {
    $estoque->removerProduto('Mouse', 3);
    echo "Removido 3 unidades de Mouse. Estoque atual: " . $estoque->consultarEstoque('Mouse') . "\n";
} catch (InvalidArgumentException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}

// Demonstração de Cenário de Erro
echo "\n--- Teste de Erro: Remover Quantidade Insuficiente ---\n";
try {
    // Mouse tem 7. Tenta remover 10.
    $estoque->removerProduto('Mouse', 10); 
} catch (InvalidArgumentException $e) {
    echo "Sucesso: Exceção capturada! Mensagem: " . $e->getMessage() . "\n";
}

echo "\n--- Estoque Final ---\n";
print_r($estoque->listarProdutos());

?>