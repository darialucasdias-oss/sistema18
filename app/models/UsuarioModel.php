<?php
declare(strict_types=1);

/**
 * Modelo de los usuarios del sistema: tabla tbl_18_usuarios.
 * Columnas: id, usuario, nombre, email, password_hash, rol, estatus, created_at.
 * password_hash nunca se lee: sólo se escribe (cifrado con password_hash de PHP).
 */
final class UsuarioModel
{
    public const ROLES = [
        'administrador' => 'Administrador',
        'supervisor'    => 'Supervisor',
        'operador'      => 'Operador',
        'conductor'     => 'Conductor',
        'solo_lectura'  => 'Solo lectura',
    ];

    private const TABLA = 'tbl_18_usuarios';
    private const COLUMNAS = 'id,usuario,nombre,email,rol,estatus,created_at';

    public function listar(): array
    {
        return Supabase::consultar(self::TABLA, 'GET', [], 'select=' . self::COLUMNAS . '&order=id.desc&limit=1000');
    }

    public function obtener(string $id): array
    {
        if (!Model::idValido($id)) {
            return ['error' => true, 'mensaje' => 'Identificador no válido.', 'datos' => []];
        }

        return Supabase::consultar(self::TABLA, 'GET', [], 'select=' . self::COLUMNAS . '&limit=1&id=eq.' . rawurlencode($id));
    }

    /** Busca credenciales por usuario o correo; el hash nunca se envía a una vista. */
    public function buscarCredenciales(string $identificador): array
    {
        $valor = rawurlencode(mb_strtolower(trim($identificador)));
        $filtro = 'select=id,usuario,nombre,email,password_hash,rol,estatus&limit=1&or=(usuario.eq.'
            . $valor . ',email.ilike.' . $valor . ')';

        return Supabase::consultar(self::TABLA, 'GET', [], $filtro);
    }

    /** Crea una cuenta estándar desde el formulario público. */
    public function registrarCuenta(array $entrada): array
    {
        $entrada['rol'] = 'operador';
        $entrada['estatus'] = '1';

        [$datos, $errores] = $this->validar($entrada);
        if ($errores) {
            return ['error' => true, 'mensaje' => implode(' ', $errores), 'datos' => []];
        }

        if (trim((string)($entrada['email'] ?? '')) === '') {
            return ['error' => true, 'mensaje' => 'El correo electrónico es obligatorio.', 'datos' => []];
        }

        return self::traducir($this->crear($datos));
    }

    public function crear(array $datos): array
    {
        return self::traducir(Supabase::consultar(self::TABLA, 'POST', $datos));
    }

    public function actualizar(string $id, array $datos): array
    {
        if (!Model::idValido($id)) {
            return ['error' => true, 'mensaje' => 'Identificador no válido.', 'datos' => []];
        }

        return self::traducir(Supabase::consultar(self::TABLA, 'PATCH', $datos, 'id=eq.' . rawurlencode($id)));
    }

    public function eliminar(string $id): array
    {
        if (!Model::idValido($id)) {
            return ['error' => true, 'mensaje' => 'Identificador no válido.', 'datos' => []];
        }

        return self::traducir(Supabase::consultar(self::TABLA, 'DELETE', [], 'id=eq.' . rawurlencode($id)));
    }

    /**
     * Valida lo recibido del formulario. $idActual vacío = usuario nuevo.
     * La contraseña es obligatoria siempre (también al editar).
     *
     * @return array{0: array, 1: array} [datos limpios, lista de errores]
     */
    public function validar(array $entrada, string $idActual = ''): array
    {
        $datos = [];
        $errores = [];
        $editando = $idActual !== '';
        $actual = $editando ? ($this->obtener($idActual)['datos'][0] ?? []) : [];

        // Usuario (único, en minúsculas)
        $usuario = mb_strtolower(trim((string)($entrada['usuario'] ?? '')));

        if ($usuario === '') {
            $errores[] = 'El campo «Usuario» es obligatorio.';
        } elseif (!preg_match('/^[a-z0-9._-]{3,50}$/', $usuario)) {
            $errores[] = '«Usuario» debe tener de 3 a 50 caracteres: letras, números, punto, guion o guion bajo.';
        } else {
            $repetido = Supabase::consultar(self::TABLA, 'GET', [], 'select=id&limit=1&usuario=eq.' . rawurlencode($usuario));
            $otro = $repetido['datos'][0]['id'] ?? null;

            if (!$repetido['error'] && $otro !== null && (string)$otro !== $idActual) {
                $errores[] = 'Ya existe un usuario con ese nombre de usuario.';
            } else {
                $datos['usuario'] = $usuario;
            }
        }

        // Nombre
        $nombre = trim((string)($entrada['nombre'] ?? ''));

        if ($nombre === '') {
            $errores[] = 'El campo «Nombre» es obligatorio.';
        } elseif (mb_strlen($nombre) > 100) {
            $errores[] = '«Nombre» admite como máximo 100 caracteres.';
        } else {
            $datos['nombre'] = $nombre;
        }

        // Correo (opcional)
        $email = mb_strtolower(trim((string)($entrada['email'] ?? '')));

        if ($email === '') {
            $datos['email'] = null;
        } elseif (mb_strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido.';
        } else {
            $datos['email'] = $email;
        }

        // Rol (en edición se acepta también el que ya tenía)
        $rol = trim((string)($entrada['rol'] ?? ''));
        $permitidos = array_map('strval', array_keys(self::ROLES));

        if ($editando && isset($actual['rol'])) {
            $permitidos[] = (string)$actual['rol'];
        }

        if (in_array($rol, $permitidos, true)) {
            $datos['rol'] = $rol;
        } else {
            $errores[] = 'El rol seleccionado no es válido.';
        }

        // Estatus: 1 = Activo, 2 = Inactivo
        $estatus = (string)($entrada['estatus'] ?? '1');

        if (in_array($estatus, ['1', '2'], true)) {
            $datos['estatus'] = (int)$estatus;
        } else {
            $errores[] = 'El estatus seleccionado no es válido.';
        }

        // Contraseña (se guarda cifrada)
        $clave = (string)($entrada['password'] ?? '');
        $clave2 = (string)($entrada['password2'] ?? '');

        if ($clave === '' && $clave2 === '') {
            $errores[] = 'La contraseña es obligatoria.';
        } elseif (strlen($clave) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        } elseif (strlen($clave) > 72) {
            $errores[] = 'La contraseña admite como máximo 72 caracteres.';
        } elseif ($clave !== $clave2) {
            $errores[] = 'Las contraseñas no coinciden.';
        } else {
            $datos['password_hash'] = password_hash($clave, PASSWORD_DEFAULT);
        }

        return [$datos, $errores];
    }

    /** Convierte errores técnicos de PostgreSQL en mensajes entendibles. */
    private static function traducir(array $resultado): array
    {
        if (!$resultado['error']) {
            return $resultado;
        }

        $mensaje = strtolower((string)$resultado['mensaje']);

        if (str_contains($mensaje, 'foreign key')) {
            $resultado['mensaje'] = 'No se puede eliminar: el usuario tiene asignaciones en algún módulo. Márcalo como Inactivo en su lugar.';
        } elseif (str_contains($mensaje, 'duplicate key') || str_contains($mensaje, 'unique')) {
            $resultado['mensaje'] = 'Ya existe un usuario con ese nombre de usuario o correo.';
        } elseif (str_contains($mensaje, 'row-level security')) {
            $resultado['mensaje'] = 'Supabase rechazó la operación por seguridad (RLS). Crea una política que permita escribir en tbl_18_usuarios.';
        }

        return $resultado;
    }
}
