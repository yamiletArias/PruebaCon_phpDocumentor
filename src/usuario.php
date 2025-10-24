<?php

/**
 * Clase para gestionar usuarios
 */

class Usuario
{
    
    /**
     * @var string nombre del usuario
     */
    private $nombre;

    /**
     * @var string Email del usuario
     */
    private $email;

    /**
     * Constructor de la clase
     * @param string $nombre Nombre del usuario
     * @param string $email Email del usuario
     */
    public function __CONSTRUCT(string $nombre, string $email)
    {
        $this->nombre = $nombre;
        $this->email = $email;
    }

    /**
     * Obtiene el nombre del usuario
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }
    

    /**
     * Obtiene el email del usuario
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }
    
}