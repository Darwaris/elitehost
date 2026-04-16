<?php
namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;
use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

/**
 * Description of GetNameServers
 *
 * @author inbs
 */
class SaveEmailForwarding extends Call
{
    public $action = "domains/:domain/email";
    
    public $type = parent::TYPE_POST;
}