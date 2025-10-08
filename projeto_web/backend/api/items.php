<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Item.php';

$database = new Database();
$db = $database->getConnection();

$item = new Item($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->nome) && !empty($data->usuario_id)) {
            $item->nome = $data->nome;
            $item->descricao = $data->descricao;
            $item->categoria = $data->categoria;
            $item->preco = $data->preco;
            $item->quantidade = $data->quantidade;
            $item->usuario_id = $data->usuario_id;

            if($item->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "Item criado com sucesso."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Não foi possível criar o item."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Dados incompletos."));
        }
        break;

    case 'GET':
        $stmt = $item->read();
        $num = $stmt->rowCount();

        if($num > 0) {
            $itens_arr = array();
            $itens_arr["data"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($itens_arr["data"], $row);
            }

            http_response_code(200);
            echo json_encode($itens_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Nenhum item encontrado."));
        }
        break;
}
?>