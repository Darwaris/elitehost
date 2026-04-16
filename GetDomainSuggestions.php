<?php

namespace ModulesGarden\DomainsReseller\Registrar\elitehosts\Calls;

use ModulesGarden\DomainsReseller\Registrar\elitehosts\Core\Call;

class GetDomainInformation extends Call
{
    public $action = 'domains/:domain/information';

    public $type = parent::TYPE_GET;
}