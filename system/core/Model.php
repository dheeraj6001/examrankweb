<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/** Base model. Gives models access to loaded libraries/models via $this->name. */
#[AllowDynamicProperties]
class CI_Model
{
    public function __get(string $name): mixed
    {
        return get_instance()->$name ?? null;
    }
}
