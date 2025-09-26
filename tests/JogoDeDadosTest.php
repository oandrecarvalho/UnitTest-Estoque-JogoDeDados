<?php
// Certifique-se de que o PHPUnit está configurado para carregar a classe JogoDeDados
require_once dirname(__DIR__) . '/src/JogoDeDados.php';

use PHPUnit\Framework\TestCase;

class JogoDeDadosTest extends TestCase
{
    /**
     * Cenário 1: O resultado da jogada está sempre dentro do intervalo válido (1..N).
     * [Sugestão de Teste 1: Resultado sempre dentro do intervalo 1..N. [cite: 187]]
     */
    public function testResultadoDaJogadaEstaNoIntervalo()
    {
        $dado6Lados = new JogoDeDados(6);
        $resultado = $dado6Lados->jogar();

        // O resultado deve ser maior ou igual a 1.
        $this->assertGreaterThanOrEqual(1, $resultado, "O resultado deve ser no mínimo 1.");
        // O resultado deve ser menor ou igual a 6.
        $this->assertLessThanOrEqual(6, $resultado, "O resultado deve ser no máximo 6.");
    }

    /**
     * Cenário 2: O histórico registra cada jogada corretamente.
     * [Sugestão de Teste 2: Histórico deve registrar cada jogada. [cite: 190]]
     */
    public function testJogadasSaoRegistradasNoHistorico()
    {
        $dado10Lados = new JogoDeDados(10);
        $dado10Lados->jogar();
        $dado10Lados->jogar(); // Duas jogadas.

        $historico = $dado10Lados->getHistorico();

        // Verifica se há 2 registros no histórico[cite: 191].
        $this->assertCount(2, $historico);
        // Verifica se cada registro tem as chaves 'valor' e 'data'[cite: 192].
        $this->assertArrayHasKey('valor', $historico[0]);
        $this->assertArrayHasKey('data', $historico[1]);
    }
    
    /**
     * Cenário de Erro (Destaque para Apresentação):
     * Testar a criação de um dado com um número de lados inválido (ex: 0).
     */
    public function testNaoPermiteCriarDadoComLadosInvalidos()
    {
        // Espera-se que uma exceção do tipo InvalidArgumentException seja lançada.
        $this->expectException(InvalidArgumentException::class);
        $dadoInvalido = new JogoDeDados(1); // Mínimo é 2.
    }

public function testResultadoComDiferentesLados()
{
    // Testa dado de 20 lados (D20)
    $d20 = new JogoDeDados(20);
    $resultado20 = $d20->jogar();
    $this->assertGreaterThanOrEqual(1, $resultado20, "D20 deve ser no mínimo 1.");
    $this->assertLessThanOrEqual(20, $resultado20, "D20 deve ser no máximo 20.");

    // Testa dado de 4 lados (D4)
    $d4 = new JogoDeDados(4);
    $resultado4 = $d4->jogar();
    $this->assertGreaterThanOrEqual(1, $resultado4, "D4 deve ser no mínimo 1.");
    $this->assertLessThanOrEqual(4, $resultado4, "D4 deve ser no máximo 4.");
}

public function testCadaRegistroHistoricoTemDetalhesCompletos()
{
    $dado = new JogoDeDados(6);
    $dado->jogar();
    
    $historico = $dado->getHistorico();
    $this->assertCount(1, $historico);
    
    $primeiroRegistro = $historico[0];
    
    // Verifica se o array contém o valor da jogada
    $this->assertArrayHasKey('valor', $primeiroRegistro);
    // Verifica se o array contém a data/hora
    $this->assertArrayHasKey('data', $primeiroRegistro);
    // Verifica se o valor é um inteiro válido dentro do intervalo (1-6)
    $this->assertIsInt($primeiroRegistro['valor']);
    $this->assertGreaterThanOrEqual(1, $primeiroRegistro['valor']);
}

// [Cenário de Inicialização]: Verificar se um dado recém-criado tem histórico vazio.
public function testHistoricoDeveEstarVazioAoInicializar()
{
    $dado = new JogoDeDados(10);
    $this->assertEmpty($dado->getHistorico(), "O histórico deve estar vazio antes da primeira jogada.");
}
}