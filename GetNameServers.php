<?php
namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;
use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

/**
 * Description of GetEppCode
 *
 * @author inbs
 */
class GetEppCode extends Call
{
    public $action = "domains/:domain/eppcode";
    
    public $type = parent::TYPE_GET;
}