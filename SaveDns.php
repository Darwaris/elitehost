<?php
namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;
use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

/**
 * Description of TransferDomain
 *
 * @author inbs
 */
class SaveContactDetails extends Call
{
    public $action = "domains/:domain/contact";
    
    public $type = parent::TYPE_POST;
}