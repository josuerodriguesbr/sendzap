<?php
header('Content-Type: application/json');

$caminhoArquivo = '../dados/config.json';

// Função para ler config
function lerConfig($caminho) {
    if (!file_exists($caminho)) {
        return [
            'mensagem' => '',
            'link' => '',
            'imagem' => ''
        ];
    }
    $conteudo = file_get_contents($caminho);
    return json_decode($conteudo, true);
}

// Função para salvar config
function salvarConfig($caminho, $config) {
    return file_put_contents($caminho, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        echo json_encode(lerConfig($caminhoArquivo));
        break;

    case 'POST':
        $dadosInput = json_decode(file_get_contents('php://input'), true);
        if (isset($dadosInput['mensagem'])) {
            $config = [
                'mensagem' => $dadosInput['mensagem'] ?? '',
                'link' => $dadosInput['link'] ?? '',
                'imagem' => $dadosInput['imagem'] ?? ''
            ];
            salvarConfig($caminhoArquivo, $config);
            echo json_encode(['sucesso' => true, 'config' => $config]);
        } else {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados inválidos']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['erro' => 'Método não permitido']);
        break;
}
