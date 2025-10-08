<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->email) && !empty($data->senha)) {
    $user->email = $data->email;
    $user->senha = $data->senha;

    if($user->login()) {
        http_response_code(200);
        echo json_encode(array(
            "message" => "Login realizado com sucesso.",
            "user" => array(
                "id" => $user->id,
                "nome" => $user->nome,
                "email" => $user->email
            )
        ));
    } else {
        http_response_code(401);
        echo json_encode(array("message" => "Credenciais inválidas."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Dados incompletos."));
}
?>