<?php

namespace App\Models;

use CodeIgniter\Model;

class CabanaModel extends Model
{
    protected $table = 'cabanas';
    protected $primaryKey = 'cabana_id';

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'imagen',
        'precio',
        'capacidad_id'
    ];
    public function obtenerPrecio($cabana_id)
{
    $cabana = $this->find($cabana_id);

    return $cabana ? $cabana['precio'] : 0;
}
}

