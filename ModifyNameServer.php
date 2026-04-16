<?php

namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;

use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

class GetTldPricing extends Call
{
    public $action = "tlds/pricing";

    public $type = parent::TYPE_GET;
}