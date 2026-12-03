<?php
// Model for the "titulos" table
class Titulo
{
    private PDO $db;
    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private string $precio = '';
    private string $avance = '';
    private string $total_ventas = '';
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '';
    private array $errores = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Assign and clean the data coming from a form
    public function setDatos(array $d): void
    {
        $this->id_titulo    = trim($d['id_titulo'] ?? '');
        $this->titulo       = trim($d['titulo'] ?? '');
        $this->tipo         = trim($d['tipo'] ?? '');
        $this->id_pub       = trim($d['id_pub'] ?? '');
        $this->precio       = trim($d['precio'] ?? '');
        $this->avance       = trim($d['avance'] ?? '');
        $this->total_ventas = trim($d['total_ventas'] ?? '');
        $this->notas        = trim($d['notas'] ?? '');
        $this->fecha_pub    = trim($d['fecha_pub'] ?? '');
        $this->contrato     = trim($d['contrato'] ?? '');
    }

    public function getErrores(): array
    {
        return $this->errores;
    }

    // Basic validations
    private function validar(bool $esNuevo): bool
    {
        $this->errores = [];

        if ($this->id_titulo === '') {
            $this->errores[] = 'El ID del título es obligatorio.';
        } elseif (strlen($this->id_titulo) > 6) {
            $this->errores[] = 'El ID no puede tener más de 6 caracteres.';
        } elseif ($esNuevo && $this->existe($this->id_titulo)) {
            $this->errores[] = 'Ya existe un título con ese ID.';
        }

        if ($this->titulo === '') {
            $this->errores[] = 'El título no puede estar vacío.';
        } elseif (strlen($this->titulo) > 60) {
            $this->errores[] = 'El título no puede tener más de 60 caracteres.';
        }

        if ($this->tipo === '') {
            $this->errores[] = 'El tipo es obligatorio.';
        } elseif (strlen($this->tipo) > 15) {
            $this->errores[] = 'El tipo no puede tener más de 15 caracteres.';
        }

        if ($this->id_pub === '' || !$this->existePublicador($this->id_pub)) {
            $this->errores[] = 'Debes seleccionar una editorial válida.';
        }

        if ($this->precio !== '' && (!is_numeric($this->precio) || (float) $this->precio < 0)) {
            $this->errores[] = 'El precio debe ser un número mayor o igual a 0.';
        }

        if ($this->avance !== '' && (!is_numeric($this->avance) || (float) $this->avance < 0)) {
            $this->errores[] = 'El avance debe ser un número mayor o igual a 0.';
        }

        if ($this->total_ventas !== '' &&
            (filter_var($this->total_ventas, FILTER_VALIDATE_INT) === false || (int) $this->total_ventas < 0)) {
            $this->errores[] = 'El total de ventas debe ser un entero mayor o igual a 0.';
        }

        if (strlen($this->notas) > 255) {
            $this->errores[] = 'Las notas no pueden tener más de 255 caracteres.';
        }

        $fecha = DateTime::createFromFormat('Y-m-d', $this->fecha_pub);
        if (!$fecha || $fecha->format('Y-m-d') !== $this->fecha_pub) {
            $this->errores[] = 'La fecha de publicación no es válida.';
        }

        if (!in_array($this->contrato, ['0', '1'], true)) {
            $this->errores[] = 'Selecciona si el título tiene contrato.';
        }

        return count($this->errores) === 0;
    }

    // Titles with the publisher name (JOIN)
    public function getAll(): array
    {
        $sql = 'SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Publishers for the <select> of the form
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function existePublicador(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Empty optional numbers are saved as NULL
    private function numeroONull(string $valor, bool $entero = false): int|float|null
    {
        if ($valor === '') {
            return null;
        }
        return $entero ? (int) $valor : (float) $valor;
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        if (!$this->validar(true)) {
            return false;
        }

        $sql = 'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id, :titulo, :tipo, :pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $this->id_titulo,
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->numeroONull($this->precio),
            ':avance'   => $this->numeroONull($this->avance),
            ':ventas'   => $this->numeroONull($this->total_ventas, true),
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub . ' 00:00:00',
            ':contrato' => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_titulo'] = $id; // the ID is never modified
        $this->setDatos($datos);
        if (!$this->validar(false)) {
            return false;
        }

        $sql = 'UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :pub, precio = :precio,
                avance = :avance, total_ventas = :ventas, notas = :notas, fecha_pub = :fecha, contrato = :contrato
                WHERE id_titulo = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->numeroONull($this->precio),
            ':avance'   => $this->numeroONull($this->avance),
            ':ventas'   => $this->numeroONull($this->total_ventas, true),
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub . ' 00:00:00',
            ':contrato' => $this->contrato,
            ':id'       => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }
}