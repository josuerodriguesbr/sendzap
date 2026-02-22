<?php
header('Content-Type: application/json');

$caminhoArquivo = '../dados/contatos.json';

// Função para ler contatos
function lerContatos($caminho) {
    if (!file_exists($caminho)) {
        return [];
    }
    $conteudo = file_get_contents($caminho);
    return json_decode($conteudo, true) ?? [];
}

// Função para salvar contatos
function salvarContatos($caminho, $contatos) {
    return file_put_contents($caminho, json_encode($contatos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        echo json_encode(lerContatos($caminhoArquivo));
        break;

    case 'POST':
        $dadosInput = json_decode(file_get_contents('php://input'), true);
        if (isset($dadosInput['nome']) && isset($dadosInput['telefone'])) {
            $contatos = lerContatos($caminhoArquivo);
            $novoContato = [
                'id' => uniqid(),
                'nome' => $dadosInput['nome'],
                'telefone' => preg_replace('/\D/', '', $dadosInput['telefone'])
            ];
            $contatos[] = $novoContato;
            salvarContatos($caminhoArquivo, $contatos);
            echo json_encode(['sucesso' => true, 'contato' => $novoContato]);
        } else {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados inválidos']);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $contatos = lerContatos($caminhoArquivo);
            $contatosFiltrados = array_values(array_filter($contatos, function($c) use ($id) {
                return $c['id'] !== $id;
            }));
            salvarContatos($caminhoArquivo, $contatosFiltrados);
            echo json_encode(['sucesso' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['erro' => 'ID não informado']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['erro' => 'Método não permitido']);
        break;
}
