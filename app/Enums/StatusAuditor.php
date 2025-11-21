<?php

namespace App\Enums;

class StatusAuditor

{
    const FREELANCE = 'freelance';

    const FTE = 'fte';

    const FREELANCE_LABEL = 'Freelance';

    const FTE_LABEL = 'FTE';

    /**

     * @return string[]

     */

    public static function status_auditor(): array

    {

        return [

            self::FREELANCE,

            self::FTE,

        ];

    }

    public static function convertKeyToName(string $key)

    {

        $types = [

            self::YES => self::FREELANCE_LABEL,

            self::NO => self::FTE_LABEL,

        ];

        return isset($types[$key]) ? $types[$key] : null;

    }
}

