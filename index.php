<?php
require 'Estudiante.php';
$e1=new Estudiante('Juan Pérez','2026001','Informática',95);
$e2=new Estudiante('María López','2026002','Informática',68);
echo '<h2>Sistema de Gestión de Estudiantes</h2>';
echo $e1->mostrarDatos().'Estado: '.$e1->aprobar().'<br><br>';
echo $e2->mostrarDatos().'Estado: '.$e2->aprobar();
?>