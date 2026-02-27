<?php
class GestorSQL extends Connection{

    function __construct(){
        parent::__construct();
    }
public function listar(){
    $query = 'SELECT * from bici';
    $stmt = $this->conexion->query($query);
    $listado = [];
    while ($value = $stmt->fetch(PDO::FETCH_ASSOC)){
        $bici = new Bici($value['id'], $value['nombre'], $value['precio'], $value['electrica']);
    }
    $listado[] = $bici;
    return $listado;
}

// public function crear(){
    
// }

// public function editar(){
    
// }
// public function buscar(){
    
// }
// public function eliminar(){
    
// }
}