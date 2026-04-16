<?php
namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;
use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

/**
 * Description of RegisterNameServer
 *
 * @author inbs
 */
class RegisterNameServer extends Call
{
    public $action = "domains/:domain/nameservers/register";
    
    public $type = parent::TYPE_POST;
}