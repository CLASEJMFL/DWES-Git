<?php
require_once __DIR__."/Alumno.php";
class AlmacenJSON {
    private string $archivo;
    public function __construct(){ $this->archivo=__DIR__."/alumnos.json"; if(!file_exists($this->archivo)) file_put_contents($this->archivo,"[]"); }
    public function todos(): array {
        $f=fopen($this->archivo,"r");
        if(!$f) return [];
        $contenido=fread($f,filesize($this->archivo) ?: 1);
        fclose($f);
        $datos=json_decode($contenido,true);
        return is_array($datos)?$datos:[];
    }
    private function guardar(array $datos): void {
        $f=fopen($this->archivo,"c+");
        if(!$f) throw new RuntimeException("No se puede abrir el fichero JSON");
        try { if(!flock($f,LOCK_EX)) throw new RuntimeException("No se puede bloquear el fichero");
            ftruncate($f,0); rewind($f); fwrite($f,json_encode(array_values($datos),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); fflush($f); flock($f,LOCK_UN);
        } finally { fclose($f); }
    }
    public function insertar(Alumno $alumno): void { $datos=$this->todos(); $datos[]=$alumno->jsonSerialize(); $this->guardar($datos); }
    public function actualizar(int $indice,Alumno $alumno): bool {
        $datos=$this->todos(); if(!isset($datos[$indice])) return false;
        $datos[$indice]=$alumno->jsonSerialize(); $this->guardar($datos); return true;
    }
    public function eliminar(int $indice): bool {
        $datos=$this->todos(); if(!isset($datos[$indice])) return false;
        array_splice($datos,$indice,1); $this->guardar($datos); return true;
    }
    public function seleccionar(int $indice): ?array { $datos=$this->todos(); return $datos[$indice]??null; }
}
