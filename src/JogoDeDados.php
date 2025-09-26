<?php

class JogoDeDados
{
    // Atributos
    private int $lados; 
    private array $historico; // Armazena o registro de cada jogada (valor e data).

    public function __construct(int $lados)
    {
        // Garante que o dado tenha pelo menos 2 lados.
        if ($lados < 2) {
            throw new InvalidArgumentException("Um dado deve ter pelo menos 2 lados.");
        }
        $this->lados = $lados;
        $this->historico = []; // Inicializa o histórico vazio.
    }

    public function jogar(): int
    {
        // Gera um número aleatório entre 1 e o número de lados.
        $resultado = rand(1, $this->lados); 

        // Adiciona a jogada ao histórico.
        $this->historico[] = [
            'valor' => $resultado,
            'data' => date('Y-m-d H:i:s')
        ];

        return $resultado;
    }

    
    public function getHistorico(): array
    {
        return $this->historico;
    }
}