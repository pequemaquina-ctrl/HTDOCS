<?php
$db = json_decode(file_get_contents('credenciales.txt'), true);

function conectarBd($db)
{
    try {
        $conn = new PDO(
            "mysql:host={$db['host']};dbname={$db['db']};charset=utf8",
            $db['username'],
            $db['password']
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $exception) {
        exit($exception->getMessage());
    }
}
$dbCon = conectarBd($db);


if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT * from alumnos";
    $resultado = $dbCon->query($sql);
    $miArrayPrin = array();
    $miArray = array();
    while ($registro = $resultado->fetch()) {
        $miArray["nombre"] = $registro["nombre"];
        $miArray["apellido1"] = $registro["apellido1"];
        $miArray["apellido2"] = $registro["apellido2"];
        $miArray["telefono"] = $registro["telefono"];
        $miArrayPrin[$registro["id"]] = $miArray;
    }
    echo json_encode($miArrayPrin);
}

if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    $sql = $dbCon->prepare("DELETE FROM alumnos where id=:id");
    $sql->bindValue(':id', $input['id']);
    $sql->execute();
    header("HTTP/1.1 200 OK");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    $postId = $input['id'];
    $telefono = $input['telefono'];
    $sql = "
UPDATE alumnos
SET telefono='{$telefono}'
WHERE id={$postId}
";
    echo $sql;
    $dbCon->exec($sql);
    header("HTTP/1.1 200 OK");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $sql = "INSERT INTO alumnos (nombre, apellido1, apellido2, telefono) VALUES ('{$input['nombre']}', '{$input['apellido1']}', '{$input['apellido2']}', '{$input['telefono']}')";
    echo $sql;
    $dbCon->exec($sql);
    $aluId = $dbCon->lastInsertId();
    if ($aluId) {
        $input['id'] = $aluId;
        header("HTTP/1.1 200 OK");
        echo json_encode($input);
        exit();
    }
}
