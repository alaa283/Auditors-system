<?php

namespace App\Enums;

class StatusFinding

{
    const PENDING = 'pending';

    const FINSHIED = 'finished';
    /**

     * @return string[]

     */

    public static function status_finding(): array

    {

        return [

            self::PENDING,

            self::FINSHIED,

        ];

    }


}

