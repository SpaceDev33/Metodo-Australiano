<?php
// save.php - recebe JSON com name, email, whatsapp via POST e grava em dados_cadastro.csv

header('Content-Type: application/json');

// Permitir chamadas do mesmo domínio; ajuste se precisar de CORS
// header('Access-Control-Allow-Origin: *');
// header('Access-Control-Allow-Headers: Content-Type');

// Obtém corpo bruto da requisição
$raw = file_get_contents('php://input');
if (!$raw) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Nenhum dado recebido']);
    exit;
}

// Decodifica JSON
$data = json_decode($raw, true);
if (!$data || !isset($data['name'], $data['email'], $data['whatsapp'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Dados inválidos']);
    exit;
}

$name = trim($data['name']);
$email = trim($data['email']);
$whatsapp = trim($data['whatsapp']);

$filepath = __DIR__ . DIRECTORY_SEPARATOR . 'dados_cadastro.csv';

// Verifica se o arquivo existe para decidir se escreve cabeçalho
$file_exists = file_exists($filepath);

$handle = fopen($filepath, 'a');
if ($handle === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Não foi possível abrir o arquivo.']);
    exit;
}

// Se o arquivo ainda não existia, escreve o cabeçalho
if (!$file_exists) {
    fputcsv($handle, ['Nome', 'Email', 'WhatsApp']);
}

// Escreve a linha de dados
fputcsv($handle, [$name, $email, $whatsapp]);

fclose($handle);

echo json_encode(['status' => 'success']);
?>