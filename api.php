<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare('SELECT * FROM mascotas WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($row ?: ['error' => 'No encontrado']);
        } else {
            $stmt = $pdo->query('SELECT * FROM mascotas');
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $stmt = $pdo->prepare('INSERT INTO mascotas (nombre, especie, dueño) VALUES (?, ?, ?)');
        $stmt->execute([$input['nombre'], $input['especie'], $input['dueño']]);
        echo json_encode(['id' => $pdo->lastInsertId(), 'mensaje' => 'Creado']);
        break;

    case 'PUT':
        $putData = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare('UPDATE mascotas SET nombre = ?, especie = ?, dueño = ? WHERE id = ?');
        $stmt->execute([$putData['nombre'], $putData['especie'], $putData['dueño'], $putData['id']]);
        echo json_encode(['mensaje' => 'Actualizado']);
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare('DELETE FROM mascotas WHERE id = ?');
        $stmt->execute([$data['id']]);
        echo json_encode(['mensaje' => 'Eliminado']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}
