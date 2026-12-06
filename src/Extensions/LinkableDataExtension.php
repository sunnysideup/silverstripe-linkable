<?php

namespace Sheadawson\Linkable\Extensions;

use SilverStripe\Core\Extension;
use Sheadawson\Linkable\Models\Link;
use SilverStripe\Core\Config\Config;

/**
 * Class LinkableDataExtension
 * @author Ryan
 * @package Sheadawson\Linkable
 */
class LinkableDataExtension extends Extension
{
    public function onBeforeDuplicate()
    {
        $hasOne = Config::inst()->get($this->getOwner()::class, 'has_one');

        // loop through has_one relationships and reset any Link fields
        if ($hasOne) {
            foreach ($hasOne as $field => $fieldType) {
                if ($fieldType === Link::class) {
                    $this->getOwner()->{$field . 'ID'} = 0;
                }
            }
        }
    }

}
