<?php

$nombre = "Firulais";           
$especie = "perro";             
$edad = 4;                    
$peso = 8.5;                   
$vacunado = true;             
$duenio = "Ana García";        

echo "<pre>"; 

echo "\n";


$meses = $edad * 12;                       
$gramos = $peso * 1000;               
$etapa = ($edad >= 7) ? "Senior" : "Adulto joven"; 

$estado_vacuna = $vacunado ? "Sí" : "No";   

echo "=== FICHA DE MASCOTA ===\n";
echo "Paciente: {$nombre} ({$especie})\n";
echo "Dueño: {$duenio}\n";
echo "Edad: {$edad} años ({$meses} meses) — {$etapa}\n";
echo "Peso: {$peso} kg ({$gramos} gramos)\n";
echo "Vacunado: {$estado_vacuna}\n";

$ultima_visita = '2024-11-15';
$hoy_timestamp = time();
$visita_timestamp = strtotime($ultima_visita);
$diferencia_segundos = $hoy_timestamp - $visita_timestamp;
$dias_pasados = floor($diferencia_segundos / (60 * 60 * 24));

echo "\n=== INFORMACIÓN ADICIONAL ===\n";
echo "Última visita: {$ultima_visita}\n";
echo "Días transcurridos: {$dias_pasados} días\n";

echo "</pre>";
?>