<?php


// function buscarUsuario(PDO $conexion, string $email): array|false {
//     $sql = "SELECT email, password
//             FROM usuarios
//             WHERE email = '$email'
//             AND rol = 'estudiante'
//             AND activo = 1";

//     $stmt = $conexion->prepare($sql);
    
//     return $stmt->fetch(PDO::FETCH_ASSOC);
// }


function buscarUsuario(PDO $conexion, string $email): array|false {
  $sql = "SELECT email, password
            FROM usuarios
            WHERE email = ?
            AND rol =?
            AND activo = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$email, 'estudiante', 1]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function buscarEstudiantes()
{
   
        $con = getConnection();

        $stmt = $con->prepare("SELECT nombre, apellidos FROM usuarios WHERE ROL=? and activo=? ORDER BY apellidos");

        $stmt->execute(["estudiante", 1]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    

}

function mostrarEstudiantes(array $estudiantes)
{
    if ($estudiantes) {
        echo "<ul>";
        foreach ($estudiantes as $estudiante) {
            echo "<li>" . htmlspecialchars($estudiante['apellidos']) . ", " . htmlspecialchars($estudiante['nombre']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No se encontraron estudiantes activos.</p>";
    }
}