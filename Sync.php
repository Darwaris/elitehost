<?php
namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;
use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

/**
 * Description of TransferDomain
 *
 * @author inbs
 */
class SaveRegistrarLock extends Call
{
    public $action = "domains/:domain/lock";
    
    public $type = parent::TYPE_POST;
}