<?php

namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;

use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

/**
 * Description of GetDomainSuggestions
 *
 * @author inbs
 */
class GetDomainSuggestions extends Call
{
    public $action = "domains/lookup/suggestions";

    public $type = parent::TYPE_POST;
}