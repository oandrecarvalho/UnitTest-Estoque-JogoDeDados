<?php
require_once dirname(__DIR__) . '/src/Estoque.php';

use PHPUnit\Framework\TestCase;

class EstoqueTest extends TestCase
{
    private Estoque $estoque;

    // Configura um novo estoque antes de cada teste
    protected function setUp(): void
    {
        $this->estoque = new Estoque();
        $this->estoque->adicionarProduto('Mouse', 10);
    }

    public function testAdicionarProdutoAtualizaEstoque()
    {
        // Adicionando novo produto
        $this->estoque->adicionarProduto('Teclado', 5);
        $this->assertEquals(5, $this->estoque->consultarEstoque('Teclado'));

        // Adicionando a um produto existente (Mouse: 10 + 3 = 13)
        $this->estoque->adicionarProduto('Mouse', 3);
        $this->assertEquals(13, $this->estoque->consultarEstoque('Mouse'));
    }

    public function testRemoverProdutoAtualizaEstoque()
    {
        // Mouse começa com 10. Remove 4 (10 - 4 = 6).
        $this->estoque->removerProduto('Mouse', 4);
        $this->assertEquals(6, $this->estoque->consultarEstoque('Mouse'));

        $this->estoque->removerProduto('Mouse', 6);
        $this->assertEquals(0, $this->estoque->consultarEstoque('Mouse'), "Estoque deve ser zero.");
        $this->assertArrayNotHasKey('Mouse', $this->estoque->listarProdutos(), "Produto deve ser removido da lista.");
    }

    public function testNaoPermiteRemoverMaisDoQueDisponivel()
    {
        // Mouse tem 10 unidades.
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Quantidade insuficiente de 'Mouse' em estoque.");
        $this->estoque->removerProduto('Mouse', 11); // Tenta remover 11.
    }

// Não permitir adicionar quantidade negativa.
public function testNaoPermiteAdicionarQuantidadeNegativa()
{
    // O setup já tem 'Mouse' com 10
    $estoque = $this->estoque; 

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage("A quantidade a adicionar deve ser positiva.");
    
    // Tenta adicionar -5 unidades (deve falhar)
    $estoque->adicionarProduto('Teclado', -5); 
}

// [Cenário de Borda]: Adicionar zero não deve ter efeito.
public function testNaoPermiteAdicionarQuantidadeZero()
{
    $estoque = $this->estoque; 
    
    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage("A quantidade a adicionar deve ser positiva.");
    
    // Tenta adicionar 0 unidades (deve falhar)
    $estoque->adicionarProduto('Mouse', 0); 
    
    // Se a exceção não fosse esperada:
    // $this->assertEquals(10, $estoque->consultarEstoque('Mouse'));
}

// [Cenário de Erro]: Remover produto inexistente não altera o estoque.
public function testRemoverProdutoInexistenteNaoAlteraEstoque()
{
    $estoque = $this->estoque;
    
    // O teste já espera uma exceção na classe Estoque.php
    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage("Produto 'Monitor' não existe no estoque.");

    // Tenta remover 5 unidades de um produto que não existe
    $estoque->removerProduto('Monitor', 5); 
    
    // Se o método optasse por não lançar exceção:
    // $this->assertCount(1, $estoque->listarProdutos()); 
}

// Consultar quantidade de produto inexistente retorna 0.
public function testConsultarProdutoInexistenteRetornaZero()
{
    $estoque = $this->estoque; // 'Mouse' com 10
    
    // Verifica se a consulta de um produto não cadastrado retorna 0
    $this->assertEquals(0, $estoque->consultarEstoque('Câmera'));
}
}