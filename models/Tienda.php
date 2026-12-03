<?php
// Model for the "tiendas" table
class Tienda
{
    private PDO $db;
    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';
    private array $errores = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Assign and clean the data coming from a form
    public function setDatos(array $d): void
    {
        $this->id_tienda     = trim($d['id_tienda'] ?? '');
        $this->nombre_tienda = trim($d['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($d['direcc_tienda'] ?? '');
        $this->ciudad        = trim($d['ciudad'] ?? '');
        $this->estado        = trim($d['estado'] ?? '');
        $this->pais          = trim($d['pais'] ?? '');
        $this->cod_postal    = trim($d['cod_postal'] ?? '');
        $this->terminos      = trim($d['terminos'] ?? '');
    }

    public function getErrores(): array
    {
        return $this->errores;
    }

    // Basic validations
    private function validar(bool $esNuevo): bool
    {
        $this->errores = [];

        if ($this->id_tienda === '') {
            $this->errores[] = 'El ID de la tienda es obligatorio.';
        } elseif (strlen($this->id_tienda) > 4) {
            $this->errores[] = 'El ID no puede tener más de 4 caracteres.';
        } elseif ($esNuevo && $this->existe($this->id_tienda)) {
            $this->errores[] = 'Ya existe una tienda con ese ID.';
        }

        if ($this->nombre_tienda === '') {
            $this->errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (strlen($this->nombre_tienda) > 40) {
            $this->errores[] = 'El nombre no puede tener más de 40 caracteres.';
        }

        if (strlen($this->direcc_tienda) > 40) $this->errores[] = 'La dirección no puede tener más de 40 caracteres.';
        if (strlen($this->ciudad) > 15)        $this->errores[] = 'La ciudad no puede tener más de 15 caracteres.';
        if (strlen($this->estado) > 2)         $this->errores[] = 'El estado no puede tener más de 2 caracteres.';
        if (strlen($this->pais) > 3)           $this->errores[] = 'El país no puede tener más de 3 caracteres.';
        if (strlen($this->cod_postal) > 5)     $this->errores[] = 'El código postal no puede tener más de 5 caracteres.';
        if (strlen($this->terminos) > 6)       $this->errores[] = 'Los términos no pueden tener más de 6 caracteres.';

        return count($this->errores) === 0;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        if (!$this->validar(true)) {
            return false;
        }

        $sql = 'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id, :nombre, :direcc, :ciudad, :estado, :pais, :cp, :terminos)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $this->id_tienda,
            ':nombre'    => $this->nombre_tienda,
            ':direcc'    => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':cp'        => $this->cod_postal,
            ':terminos'  => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id; // the ID is never modified
        $this->setDatos($datos);
        if (!$this->validar(false)) {
            return false;
        }

        $sql = 'UPDATE tiendas SET nombre_tienda = :nombre, direcc_tienda = :direcc, ciudad = :ciudad,
                estado = :estado, pais = :pais, cod_postal = :cp, terminos = :terminos
                WHERE id_tienda = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'    => $this->nombre_tienda,
            ':direcc'    => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':cp'        => $this->cod_postal,
            ':terminos'  => $this->terminos,
            ':id'        => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }
}