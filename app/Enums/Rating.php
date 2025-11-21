<?php

namespace App\Enums;

class Rating

{
    const BUSINESS_CRITICAL = 'Business Critical';

    const CRITICAL = 'Critical';

    const MAJOR = 'Major';

    const MINOR = 'Minor';
    
    const OBSERVATION = 'Observation';

    /**

     * @return string[]

     */

    public static function rating(): array

    {

        return [

            self::BUSINESS_CRITICAL,

            self::CRITICAL,

            self::MAJOR,

            self::MINOR,

            self::OBSERVATION,

        ];

    }


}

