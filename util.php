<?php

/**
 * Busca un usuario por su email en el fichero usuarios.json y devuelve un array con los datos del usuario si existe, o null si no existe.
 * @param string $email Email del usuario a buscar.
 * @return array|null Array con los datos del usuario o null si no existe.
 */
function getUsuarioBy(string $email): array|null {

    // Leer los usuarios del fichero JSON
    $contenido = file_get_contents("usuarios.json");
    //Se decodifica el contenido del fichero JSON en un array asociativo de PHP
    $usuarios = json_decode($contenido, true);

    // Buscar el usuario
    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email) {
            return $usuario;
        }
    }

    // El usuario no existe
    return null;
}
