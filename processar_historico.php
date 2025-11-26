<?php
session_start();
require 'db.php';

// Verifica se está logado
if (!isset($_SESSION['user_id'])) die("Acesso negado.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe o texto grande do Textarea
    $textoHistorico = $_POST['historico_texto']; 
    
    // Divide por linhas (PHP explode)
    $linhas = explode("\n", $textoHistorico);
    
    echo "<h3>Resumo do Processamento:</h3><ul>";

    foreach ($linhas as $linha) {
        $linha = trim($linha);
        if (empty($linha)) continue;

        // Tenta extrair dados. Exemplo de linha: "Matemática | 8.0 | Aprovado"
        // Usamos explode com '|' como separador (ajuste conforme o formato do SUAP)
        $partes = explode("|", $linha);

        if (count($partes) >= 3) {
            $disciplina = trim($partes[0]);
            $nota = floatval(str_replace(',', '.', trim($partes[1]))); // Troca vírgula por ponto
            $situacao = trim($partes[2]);

            // Salva no banco
            $stmt = $pdo->prepare("INSERT INTO historicos (id_usuario, disciplina, nota, situacao) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $disciplina, $nota, $situacao]);

            // Exibição visual simples (Feedback)
            $cor = (stripos($situacao, 'Aprovado') !== false) ? 'green' : 'red';
            echo "<li style='color:$cor'>$disciplina: $nota ($situacao)</li>";
        }
    }
    echo "</ul>";
    echo "<a href='dashboard.php'>Voltar ao Painel</a>";
}
?>