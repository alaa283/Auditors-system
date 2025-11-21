<?php

namespace App\Enums;

class ActiveAuditor

{
    const ACTIVE = 'active';

    const NOT_ACTIVE = 'not active';

    const ACTIVE_LABEL = 'Active';

    const NOT_ACTIVE_LABEL = 'Not active';

    /**

     * @return string[]

     */

    public static function active_auditor(): array

    {

        return [

            self::ACTIVE,

            self::NOT_ACTIVE,

        ];

    }

    public static function convertKeyToName(string $key)

    {

        $types = [

            self::ACTIVE => self::ACTIVE_LABEL,

            self::NOT_ACTIVE => self::NOT_ACTIVE_LABEL,

        ];

        return isset($types[$key]) ? $types[$key] : null;

    }
}

