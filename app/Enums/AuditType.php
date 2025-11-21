<?php

namespace App\Enums;

class AuditType

{
    const INITIAL = 'Initial';

    const RE_AUDIT = 'Re-audit';

    const ANNUL = 'Annul';

    const FIRST_FOLLOW_UP = 'First follow up';

    const SECOND_FOLLOW_UP = 'Second follow up';

    const SPECIAL_SCOPE = 'Special Scope';

    const INVESTIGATION = 'Investigation';

    const OTHERS = 'Others';

    /**

     * @return string[]

     */

    public static function audit_type(): array

    {

        return [

            self::INITIAL,

            self::RE_AUDIT,

            self::ANNUL,

            self::FIRST_FOLLOW_UP,

            self::SECOND_FOLLOW_UP,

            self::SPECIAL_SCOPE,

            self::INVESTIGATION,

            self::OTHERS,

        ];

    }


}

