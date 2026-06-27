<?php
class Estudiante{
private $nombre,$matricula,$carrera,$promedio;
function __construct($n,$m,$c,$p){$this->nombre=$n;$this->matricula=$m;$this->carrera=$c;$this->promedio=$p;}
function mostrarDatos(){return "Nombre: {$this->nombre}<br>Matrícula: {$this->matricula}<br>Carrera: {$this->carrera}<br>Promedio: {$this->promedio}<hr>";}
function aprobar(){return $this->promedio>=70?"Aprobado":"Reprobado";}
}
?>