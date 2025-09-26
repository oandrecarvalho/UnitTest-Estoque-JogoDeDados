<?php

class Estoque
{
    // Atributos
    private array $produtos; 

    public function __construct()
    {
        $this->produtos = [];
    }

    public function adicionarProduto(string $produto, int $quantidade): void
    {
        
        if ($quantidade <= 0) {
            throw new InvalidArgumentException("A quantidade a adicionar deve ser positiva.");
        }

        // Se o produto já existe, soma a quantidade.
        if (isset($this->produtos[$produto])) {
            $this->produtos[$produto] += $quantidade; // Soma quantidade ao adicionar produto existente.
        } else {
            // Se for um produto novo, adiciona.
            $this->produtos[$produto] = $quantidade;
        }
    }

    public function removerProduto(string $produto, int $quantidade): void
    {
        // Cenário de Erro: Não permite remover produto que não existe.
        if (!isset($this->produtos[$produto])) {
            throw new InvalidArgumentException("Produto '{$produto}' não existe no estoque.");
        }

        // Cenário de Erro: Não permite remover mais do que disponível.
        if ($this->produtos[$produto] < $quantidade) {
            throw new InvalidArgumentException("Quantidade insuficiente de '{$produto}' em estoque.");
        }
        
        // Remove a quantidade e atualiza o estoque.
        $this->produtos[$produto] -= $quantidade;

        // Se a quantidade chegar a zero, remove o produto da lista.
        if ($this->produtos[$produto] === 0) {
            unset($this->produtos[$produto]);
        }
    }

    
    public function consultarEstoque(string $produto): int
    {
        // Retorna a quantidade ou 0 se o produto não existir[cite: 150].
        return $this->produtos[$produto] ?? 0;
    }

    
    public function listarProdutos(): array
    {
        return $this->produtos;
    }
}