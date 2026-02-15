<?php
require_once __DIR__ . '/../Service/UserService.php';
require_once __DIR__ . '/../Entity/User.php';

/**
 * Controlador que maneja las peticiones HTTP.
 */
class UserController
{
    private UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function handleRequest(string $method, ?int $id = null)
    {
        header("Content-Type: application/json");

        try {
            switch ($method) {

                case "GET":
                    if ($id) {
                        echo json_encode($this->service->getById($id));
                    } else {
                        echo json_encode($this->service->getAll());
                    }
                    break;

                case "POST":
                    $data = json_decode(file_get_contents("php://input"), true);
                    $user = new User(null, $data["name"], $data["email"], $data["password"]);
                    echo json_encode(["success" => $this->service->create($user)]);
                    break;

                case "PUT":
                    $data = json_decode(file_get_contents("php://input"), true);
                    $user = new User($id, $data["name"], $data["email"], "");
                    echo json_encode(["success" => $this->service->update($user)]);
                    break;

                case "DELETE":
                    echo json_encode(["success" => $this->service->delete($id)]);
                    break;

                default:
                    http_response_code(405);
                    echo json_encode(["error" => "Método no permitido"]);
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}
