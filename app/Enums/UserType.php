<?php

namespace App\Enums;

class UserType

{
    const ADMIN = 'ADMIN';
    const COORDINATOR = 'Coordinator';
    const AUDITOR = 'Auditor';
    /**

     * @return string[]

     */

    public static function user_type(): array

    {

        return [

            self::ADMIN,
            self::COORDINATOR,
            self::AUDITOR,
        ];

    }

}

