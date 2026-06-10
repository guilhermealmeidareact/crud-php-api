<?php 

// conexão

$host    = getenv("DB_HOST");
$usuario = getenv("DB_USER");
$senha   = getenv("DB_PASS");
$banco   = getenv("DB_NAME");

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["erro" => "Falha na conexão: " . $conn->connect_error]));
}
$conn->set_charset("utf8");

// Headers para o React chamar de outro dominio
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

 
// Roteamento por método HTTP
$method = $_SERVER["REQUEST_METHOD"];
$body   = json_decode(file_get_contents("php://input"), true);
 
// Get
if ($method === "GET") {
    $res  = $conn->query("SELECT * FROM usuarios ORDER BY id ASC");
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    echo json_encode($rows);
    exit();
}
 
// Post
if ($method === "POST") {
    $nome  = $conn->real_escape_string($body["nome"]  ?? "");
    $email = $conn->real_escape_string($body["email"] ?? "");
    $idade = intval($body["idade"] ?? 0);
 
    if (!$nome || !$email || !$idade) {
        http_response_code(400);
        echo json_encode(["erro" => "Campos obrigatórios: nome, email, idade"]);
        exit();
    }
 
    $conn->query("INSERT INTO usuarios (nome, email, idade) VALUES ('$nome', '$email', $idade)");
    http_response_code(201);
    echo json_encode(["mensagem" => "Usuário cadastrado!", "id" => $conn->insert_id]);
    exit();
}
 
// Put
if ($method === "PUT") {
    $id    = intval($body["id"]    ?? 0);
    $nome  = $conn->real_escape_string($body["nome"]  ?? "");
    $email = $conn->real_escape_string($body["email"] ?? "");
    $idade = intval($body["idade"] ?? 0);
 
    if (!$id || !$nome || !$email || !$idade) {
        http_response_code(400);
        echo json_encode(["erro" => "Campos obrigatórios: id, nome, email, idade"]);
        exit();
    }
 
    $conn->query("UPDATE usuarios SET nome='$nome', email='$email', idade=$idade WHERE id=$id");
    echo json_encode(["mensagem" => "Usuário atualizado!"]);
    exit();
}
 
// Delete
if ($method === "DELETE") {
    $id = intval($_GET["id"] ?? 0);
 
    if (!$id) {
        http_response_code(400);
        echo json_encode(["erro" => "ID obrigatório"]);
        exit();
    }
 
    $conn->query("DELETE FROM usuarios WHERE id=$id");
    echo json_encode(["mensagem" => "Usuário deletado!"]);
    exit();
}
 
http_response_code(405);
echo json_encode(["erro" => "Método não permitido"]);
