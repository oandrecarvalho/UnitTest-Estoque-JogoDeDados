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
}