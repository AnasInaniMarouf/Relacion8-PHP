<?php

class RegistroTexto {
    private string $_texto;
    private DateTime $_hora;

    public function __construct(string $texto) {
        $this->_texto = $texto;
        $this->_hora = new DateTime("now");
    }

    public function __toString(): string {
        return $this->_texto . " (" . $this->_hora->format("H:i:s") . ")";
    }

    public function getTexto(): string {
        return $this->_texto;
    }

    public function getHora(): DateTime {
        return $this->_hora;
    }

    //desactivar sobrecarga dinamica de propiedades
    public function __isset(mixed $nombre):bool {
        throw new Exception("No se puede acceder a $nombre");
    }

    public function __set(mixed $nombre, $valor) {
        throw new Exception("No se puede acceder a la variable $nombre");
    }
}