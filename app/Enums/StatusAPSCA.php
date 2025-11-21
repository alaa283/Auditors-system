<?php

namespace App\Enums;

class StatusAPSCA

{
    const ASCA = 'ASCA';

    const CSCA = 'CSCA';

    const NOT_REGISTERATION = 'Not Registeration';

    const RA = 'RA';

    const ASCA_LABEL = 'ASCA';

    const CSCA_LABEL = 'CSCA';

    const NOT_REGISTERATION_LABEL = 'Not Registeration';

    const RA_LABEL = 'RA';

    /**

     * @return string[]

     */

    public static function status_apsca(): array

    {

        return [

            self::ASCA,

            self::CSCA,

            self::NOT_REGISTERATION,

            self::RA,

        ];

    }

    public static function convertKeyToName(string $key)

    {

        $types = [

            self::ASCA => self::ASCA_LABEL,

            self::CSCA => self::CSCA_LABEL,

            self::NOT_REGISTERATION => self::NOT_REGISTERATION_LABEL,

            self::RA => self::RA_LABEL,

        ];

        return isset($types[$key]) ? $types[$key] : null;

    }
}

