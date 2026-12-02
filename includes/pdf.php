<?php
/** Modelo padrão dos relatórios em PDF, sobre a biblioteca FPDF. */
require_once APP_ROOT . '/lib/fpdf/fpdf.php';

class RelatorioPdf extends FPDF
{
    private string $tituloRelatorio;
    private string $subtitulo;
    private array $colunas = [];
    private bool $emTabela = false;

    public function __construct(string $titulo, string $subtitulo)
    {
        parent::__construct('L', 'mm', 'A4'); // paisagem
        $this->tituloRelatorio = $titulo;
        $this->subtitulo = $subtitulo;
        $this->SetTitle($titulo, true);
        $this->SetMargins(10, 10);
        $this->SetAutoPageBreak(true, 15);
        $this->AliasNbPages();
        $this->AddPage();
    }

    /** O FPDF trabalha com Windows-1252; o sistema, com UTF-8. */
    private function converter(string $texto): string
    {
        $convertido = @iconv('UTF-8', 'windows-1252//TRANSLIT', $texto);
        return $convertido === false ? mb_convert_encoding($texto, 'Windows-1252', 'UTF-8') : $convertido;
    }

    /** Corta o texto (já convertido) para caber na largura da célula. */
    private function ajustar(string $texto, float $largura): string
    {
        $texto = $this->converter(str_replace(["\r", "\n"], ' ', $texto));
        if ($this->GetStringWidth($texto) <= $largura - 2) {
            return $texto;
        }
        while ($texto !== '' && $this->GetStringWidth($texto . '...') > $largura - 2) {
            $texto = substr($texto, 0, -1);
        }
        return $texto . '...';
    }

    public function Header(): void
    {
        $this->SetFillColor(13, 110, 253);
        $this->SetTextColor(255);
        $this->SetFont('Helvetica', 'B', 14);
        $this->Cell(0, 10, $this->converter('  Help Desk TI - ' . $this->tituloRelatorio), 0, 1, 'L', true);

        $this->SetTextColor(80);
        $this->SetFont('Helvetica', '', 8);
        $this->Ln(2);
        $this->MultiCell(0, 4, $this->converter($this->subtitulo));
        $emissor = function_exists('usuario') && usuario() ? ' por ' . usuario()['nome'] : '';
        $this->Cell(0, 4, $this->converter('Emitido em ' . date('d/m/Y H:i') . $emissor), 0, 1);
        $this->Ln(3);
        $this->SetTextColor(0);

        // Repete o cabeçalho da tabela quando ela continua em outra página.
        if ($this->emTabela) {
            $this->cabecalhoTabela();
        }
    }

    public function Footer(): void
    {
        $this->SetY(-12);
        $this->SetFont('Helvetica', '', 8);
        $this->SetTextColor(120);
        $this->Cell(0, 8, $this->converter('Página ' . $this->PageNo() . ' de {nb}'), 0, 0, 'C');
        $this->SetTextColor(0);
    }

    private function cabecalhoTabela(): void
    {
        $this->SetFont('Helvetica', 'B', 8);
        $this->SetFillColor(222, 226, 230);
        foreach ($this->colunas as [$rotulo, $largura, $alinhamento]) {
            $this->Cell($largura, 7, $this->ajustar($rotulo, $largura), 1, 0, $alinhamento, true);
        }
        $this->Ln();
        $this->SetFont('Helvetica', '', 8);
    }

    /**
     * Desenha uma tabela.
     * $colunas: [[rótulo, largura em mm, alinhamento L|C|R], ...]
     * $linhas: lista de arrays com os valores na mesma ordem.
     */
    public function tabela(array $colunas, array $linhas): void
    {
        $this->colunas = $colunas;

        if ($this->GetY() > $this->GetPageHeight() - 35) {
            $this->AddPage();
        }
        $this->cabecalhoTabela();
        $this->emTabela = true;

        $zebra = false;
        foreach ($linhas as $linha) {
            $this->SetFillColor(246, 247, 249);
            foreach (array_values($linha) as $i => $valor) {
                [, $largura, $alinhamento] = $colunas[$i];
                $this->Cell($largura, 6, $this->ajustar((string) $valor, $largura), 'LRB', 0, $alinhamento, $zebra);
            }
            $this->Ln();
            $zebra = !$zebra;
        }
        if (!$linhas) {
            $total = array_sum(array_column($colunas, 1));
            $this->Cell($total, 7, $this->converter('Nenhum registro encontrado.'), 1, 1, 'C');
        }
        $this->emTabela = false;
    }

    public function secao(string $titulo): void
    {
        if ($this->GetY() > $this->GetPageHeight() - 45) {
            $this->AddPage();
        }
        $this->Ln(3);
        $this->SetFont('Helvetica', 'B', 11);
        $this->Cell(0, 7, $this->converter($titulo), 0, 1);
    }

    public function linhaResumo(string $texto): void
    {
        $this->Ln(2);
        $this->SetFont('Helvetica', 'B', 9);
        $this->MultiCell(0, 5, $this->converter($texto));
    }
}
