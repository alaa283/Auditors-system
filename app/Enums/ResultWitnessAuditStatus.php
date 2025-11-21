<?php





namespace App\Enums;





class ResultWitnessAuditStatus

{

    const YES = 'yes';

    const NO = 'no';

    const YES_LABEL = 'Yes';

    const NO_LABEL = 'No';

    /**

     * @return string[]

     */

    public static function result_witness_audit_status(): array

    {

        return [

            self::YES,

            self::NO,

        ];

    }

    public static function convertKeyToName(string $key)

    {

        $types = [

            self::YES => self::YES_LABEL,

            self::NO => self::NO_LABEL,

        ];

        return isset($types[$key]) ? $types[$key] : null;

    }
}

