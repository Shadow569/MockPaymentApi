<?php
require_once __DIR__ . "/../../src/app/bootstrap.php";
//this services requests that are of the format /api/{controller}
//for example /api/payments/charge should be serviced by the controller Api\Controller\Payments\Charge
$pathParts = explode('/', $_SERVER['REQUEST_URI']);
$path = [];
$include = false;
foreach ($pathParts as $idx => $pathPart){
    if($include){
        $path[] = ucfirst(pathinfo($pathPart, PATHINFO_FILENAME)); //removes any *.ext from strings that resemble a file
    }
    if($pathPart === 'api'){
        $include = true;
    }
}

$controllerClass = "\\App\\Api\\Controllers\\" . implode('\\', $path);

if(!class_exists($controllerClass)){
    header('Content-Type: application/json');
    http_response_code(404);
    echo json_encode(['message' => 'endpoint doesnt exist']);
    exit(1);
}

/** @var \App\Api\Controllers\BaseController $controllerModel */
$controllerModel = new $controllerClass();
$request = json_decode(file_get_contents('php://input'), true);
if(method_exists($controllerModel, 'validate')){
    $validationStatus = $controllerModel->validate($request);
    if(!$validationStatus['success']){
        $controllerModel->jsonResponse($validationStatus, 400);
        exit(1);
    }
}
$controllerModel->processRequest($request);
?>