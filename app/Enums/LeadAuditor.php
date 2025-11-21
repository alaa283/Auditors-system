<?php





namespace App\Enums;





class LeadAuditor

{

    const YES = 'Yes';

    const NO = 'No';

    const LEAD = 'Lead';

    const TEAM_MEMBER = 'Team member';

    const IN_PROGRESS = 'In progress';

    const NA = 'NA';

    /**

     * @return string[]

     */

    public static function lead_auditor(): array

    {

        return [

            self::YES,

            self::NO,

            self::LEAD,

            self::TEAM_MEMBER,

            self::IN_PROGRESS,

            self::NA,

        ];

    }


}

