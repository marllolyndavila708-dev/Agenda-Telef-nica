<?php

include("conexion.php");

$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";

if ($accion == "guardar") {

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $pais = trim($_POST["pais"] ?? "");
    $oficio = trim($_POST["oficio"] ?? "");

    if ($nombre == "" || $apellido == "" || $telefono == "" || $pais == "" || $oficio == "") {
        echo "error";
        exit;
    }

    $sql = "INSERT INTO nombre (Nombre, Apellido, Telefono, Pais, Oficio)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssss", $nombre, $apellido, $telefono, $pais, $oficio);

    if ($stmt->execute()) {
        echo "ok";
    } else {
        echo "error";
    }

    $stmt->close();
    $conexion->close();
    exit;
}

if ($accion == "listar") {

    $buscar = trim($_GET["buscar"] ?? "");

    if ($buscar != "") {

        $buscar = "%" . $buscar . "%";

        $sql = "SELECT id, Nombre, Apellido, Telefono, Pais, Oficio
                FROM nombre
                WHERE Nombre LIKE ?
                OR Apellido LIKE ?
                ORDER BY id DESC";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $buscar, $buscar);
        $stmt->execute();

        $resultado = $stmt->get_result();

    } else {

        $sql = "SELECT id, Nombre, Apellido, Telefono, Pais, Oficio
                FROM nombre
                ORDER BY id DESC";

        $resultado = $conexion->query($sql);
    }

    $contactos = [];

    while ($fila = $resultado->fetch_assoc()) {
        $contactos[] = $fila;
    }

    echo json_encode($contactos, JSON_UNESCAPED_UNICODE);

    $conexion->close();
    exit;
}


if ($accion == "editar") {

    $id = intval($_POST["id"] ?? 0);

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $pais = trim($_POST["pais"] ?? "");
    $oficio = trim($_POST["oficio"] ?? "");

    if ($id <= 0) {
        echo "error";
        exit;
    }

    $sql = "UPDATE nombre
            SET Nombre = ?,
                Apellido = ?,
                Telefono = ?,
                Pais = ?,
                Oficio = ?
            WHERE id = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "sssssi",
        $nombre,
        $apellido,
        $telefono,
        $pais,
        $oficio,
        $id
    );

    if ($stmt->execute()) {
        echo "ok";
    } else {
        echo "error";
    }

    $stmt->close();
    $conexion->close();
    exit;
}

if ($accion == "eliminar") {

    $id = intval($_POST["id"] ?? 0);

    if ($id <= 0) {
        echo "error";
        exit;
    }

    $sql = "DELETE FROM nombre WHERE id = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "ok";
    } else {
        echo "error";
    }

    $stmt->close();
    $conexion->close();
    exit;
}

echo "Acción no válida";

?>