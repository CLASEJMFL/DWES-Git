<?php
class Alumno implements JsonSerializable {
    private string $nombre; private float $nota; private string $modulo; private string $grupo;
    public function __construct(string $nombre,float $nota,string $modulo,string $grupo) {
        $this->nombre=$nombre; $this->nota=$nota; $this->modulo=$modulo; $this->grupo=$grupo;
    }
    public function getNombre(): string{return $this->nombre;}
    public function setNombre(string $v):void{$this->nombre=$v;}
    public function getNota(): float{return $this->nota;}
    public function setNota(float $v):void{$this->nota=$v;}
    public function getModulo(): string{return $this->modulo;}
    public function setModulo(string $v):void{$this->modulo=$v;}
    public function getGrupo(): string{return $this->grupo;}
    public function setGrupo(string $v):void{$this->grupo=$v;}
    public function jsonSerialize(): array {
        return ["nombre"=>$this->nombre,"nota"=>$this->nota,"modulo"=>$this->modulo,"grupo"=>$this->grupo];
    }
}
