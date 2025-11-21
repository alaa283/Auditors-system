<?php

namespace App\Enums;

class CriticalityIssues

{
    const BEST_PRACTICE = 'Best Practice';

    const BUSINESS_CRITICAL = 'Business Critical';

    const CRITICAL = 'Critical';

    const MAJOR = 'Major';

    const MINOR = 'Minor';
    
    const OBSERVATION = 'Observation';

    /**

     * @return string[]

     */

    public static function criticality_issue(): array

    {

        return [

            self::BEST_PRACTICE,

            self::BUSINESS_CRITICAL,

            self::CRITICAL,

            self::MAJOR,

            self::MINOR,

            self::OBSERVATION,

        ];

    }

}

