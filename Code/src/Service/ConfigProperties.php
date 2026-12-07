<?php
declare(strict_types=1);
namespace App\Service;

use \Exception;

class ConfigProperties
{
    private array $ini;
    private $DbHost;
    private $DbName;
    private $DbUser;
    private $DbPass;
    public function __construct()
    {
        $ini = parse_ini_file(__DIR__.'/../../config.ini', false);
        if ($ini === false) {
            throw new Exception("Erreur : Problème avec le fichier de configuration");
        }
        $this->ini = $ini;
        $this->DbHost  = $this->ini['DbHost'];
        $this->DbName  = $this->ini['DbName'];
        $this->DbUser  = $this->ini['DbUser'];
        $this->DbPass  = $this->ini['DbPass'];
    }
    /**
     * Returns the contact email address from the config file
     *
     * @return string
     */
    public function getContactEmail(): string
    {
        return $this->ini['ContactEmail'] ?? 'contact@example.com';
    }
    /**
     * Returns the connection parameters from the config file
     *
     * @return array
     */
    public function connect(): array
    {
        return [
            'dsn' => 'mysql:host='.$this->DbHost.';dbname='.$this->DbName.'',
            'user' => $this->DbUser,
            'pass' => $this->DbPass
        ];
    }
}
