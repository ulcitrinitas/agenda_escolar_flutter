<?php
// ============================================
// API REST - bdAgenda / contatos
// Arquivo: api_contatos.php
// ============================================

// ---------- CORS — deve ser a PRIMEIRA coisa do arquivo ----------
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Content-Type: application/json; charset=utf-8");

// Responde imediatamente ao preflight do navegador e encerra
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ---------- Configuração do banco ----------
$host    = "localhost";
$db      = "bdAgenda";
$user    = "root";   // altere se necessário
$pass    = "";       // altere se necessário
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["erro" => "Falha na conexão: " . $e->getMessage()]);
    exit;
}

// ---------- Roteamento ----------
$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {

    // ---- LISTAR todos ou um contato ----
    case 'GET':
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
            $stmt->execute([$id]);
            $contato = $stmt->fetch();
            echo $contato
                ? json_encode($contato)
                : json_encode(["erro" => "Contato não encontrado"]);
        } else {
            $stmt = $pdo->query("SELECT * FROM contatos ORDER BY nome");
            echo json_encode($stmt->fetchAll());
        }
        break;

    // ---- INSERIR novo contato ----
    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        if (empty($dados['nome'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Nome é obrigatório"]);
            break;
        }
        $stmt = $pdo->prepare(
            "INSERT INTO contatos (nome, telefone, email) VALUES (?, ?, ?)"
        );
        $stmt->execute([
            $dados['nome'],
            $dados['telefone'] ?? null,
            $dados['email']    ?? null,
        ]);
        http_response_code(201);
        echo json_encode([
            "mensagem" => "Contato inserido com sucesso",
            "id"       => $pdo->lastInsertId()
        ]);
        break;

    // ---- ATUALIZAR contato ----
    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["erro" => "ID necessário"]);
            break;
        }
        $dados = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare(
            "UPDATE contatos SET nome=?, telefone=?, email=? WHERE id=?"
        );
        $stmt->execute([
            $dados['nome']     ?? null,
            $dados['telefone'] ?? null,
            $dados['email']    ?? null,
            $id,
        ]);
        echo json_encode(["mensagem" => "Contato atualizado com sucesso"]);
        break;

    // ---- EXCLUIR contato ----
    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["erro" => "ID necessário"]);
            break;
        }
        $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(["mensagem" => "Contato excluído com sucesso"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["erro" => "Método não permitido"]);
}