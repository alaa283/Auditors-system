<?php

namespace App\Enums;

class StatusExam

{
    const _2_ND_ATTEMPT_FOR_PART_III_SCHEDULED = '2nd attempt for Part III  Scheduled';

    const CLEARED = 'Cleared';

    const EXPIRED = 'Expired';

    const FAILED_PART_II = 'Failed part II';

    const FAILED_PART_III = 'Failed part III';

    const NA = 'NA';

    const N_A = 'N/A';

    const NILL = 'Nill';

    const NOT_ATTENDED = 'Not attended';

    const PART_1 = 'Part 1';

    const PART_2_RE_SIT_REQUIRED = 'Part -2 Re-sit required';

    const PART_3_2ND_IN_OCT = 'Part 3 - 2nd in Oct.';

    const PART_3_RESIT = 'Part 3 resit';

    const PART_II_RE_SCHEDULED = 'Part II Re_Scheduled';

    const PART_II_PENDING = 'part II pending';

    const PART_III_RE_ENNROLLED = 'Part III Re-enrolled';

    const PART_III_SCHEDULED = 'Part III _Scheduled';

    const PART_III_FAILED = 'Part III _Failed';

    const PART_III_PASSED = 'part III passed';

    const PART_III_PENDING = 'part III pending';

    const PART_3_RESIT_NEEDED = 'Part-3 Resit needed';

    const PASSED = 'Passed';

    const NOT_REGISTERATION = 'Not Registeration';

    const PLAN_PART_3 = 'Plan part3';

    const PREPARING_FOR_PART_I = 'Preparing for part I';

    const PREPARING_FOR_PART_II = 'Preparing for part II';

    const PREPARING_FOR_PART_III = 'Preparing for part III';

    const YET_TO_APPEAR = 'Yet to appear';

    const _2_ND_ATTEMPT_FOR_PART_III_SCHEDULED_LABLE = '2nd attempt for Part III  Scheduled';

    const CLEARED_LABEL = 'Cleared';

    const EXPIRED_LABEL = 'Expired';

    const FAILED_PART_II_LABEL = 'Failed part II';

    const FAILED_PART_III_LABEL = 'Failed part III';

    const NA_LABEL = 'NA';

    const N_A_LABEL = 'N/A';

    const NILL_LABEL = 'Nill';

    const NOT_ATTENDED_LABEL = 'Not attended';

    const PART_1_LABEL = 'Part 1';

    const PART_2_RE_SIT_REQUIRED_LABEL = 'Part -2 Re-sit required';

    const PART_3_2ND_IN_OCT_LABEL = 'Part 3 - 2nd in Oct.';

    const PART_3_RESIT_LABEL = 'Part 3 resit';

    const PART_II_RE_SCHEDULED_LABEL = 'Part II Re_Scheduled';

    const PART_II_PENDING_LABEL = 'part II pending';

    const PART_III_RE_ENNROLLED_LABEL = 'Part III Re-enrolled';

    const PART_III_SCHEDULED_LABEL = 'Part III _Scheduled';

    const PART_III_FAILED_LABEL = 'Part III _Failed';

    const PART_III_PASSED_LABEL = 'part III passed';

    const PART_III_PENDING_LABEL = 'part III pending';

    const PART_3_RESIT_NEEDED_LABEL = 'Part-3 Resit needed';

    const PASSED_LABEL = 'Passed';

    const NOT_REGISTERATION_LABEL = 'Not Registeration';

    const PLAN_PART_3_LABEL = 'Plan part3';

    const PREPARING_FOR_PART_I_LABEL = 'Preparing for part I';

    const PREPARING_FOR_PART_II_LABEL = 'Preparing for part II';

    const PREPARING_FOR_PART_III_LABEL = 'Preparing for part III';

    const YET_TO_APPEAR_LABEL = 'Yet to appear';
    /**

     * @return string[]

     */

    public static function status_exam(): array

    {

        return [

            self::_2_ND_ATTEMPT_FOR_PART_III_SCHEDULED,

            self::CLEARED,

            self::EXPIRED,

            self::FAILED_PART_II,

            self::FAILED_PART_III,

            self::NA,

            self::N_A,

            self::NILL,

            self::NOT_ATTENDED,

            self::PART_1,

            self::PART_2_RE_SIT_REQUIRED,

            self::PART_3_2ND_IN_OCT,

            self::PART_3_RESIT,

            self::PART_II_RE_SCHEDULED,

            self::PART_II_PENDING,

            self::PART_III_RE_ENNROLLED,

            self::PART_III_SCHEDULED,

            self::PART_III_FAILED,

            self::PART_III_PASSED,

            self::PART_III_PENDING,

            self::PART_3_RESIT_NEEDED,

            self::PASSED,

            self::NOT_REGISTERATION,

            self::PLAN_PART_3,

            self::PREPARING_FOR_PART_I,

            self::PREPARING_FOR_PART_II,

            self::PREPARING_FOR_PART_III,

            self::YET_TO_APPEAR,


        ];

    }

    public static function convertKeyToName(string $key)

    {

        $types = [

            self::_2_ND_ATTEMPT_FOR_PART_III_SCHEDULED => self::_2_ND_ATTEMPT_FOR_PART_III_SCHEDULED_LABLE,

            self::CLEARED => self::CLEARED_LABLE,
        
            self::EXPIRED => self::EXPIRED_LABLE,
        
            self::FAILED_PART_II => self::FAILED_PART_II_LABLE,
        
            self::FAILED_PART_III => self::FAILED_PART_III_LABLE,
        
            self::NA => self::NA_LABLE,
        
            self::N_A => self::N_A_LABLE,
        
            self::NILL => self::NILL_LABLE,
        
            self::NOT_ATTENDED => self::NOT_ATTENDED_LABLE,
        
            self::PART_1 => self::PART_1_LABLE,
        
            self::PART_2_RE_SIT_REQUIRED => self::PART_2_RE_SIT_REQUIRED_LABLE,
        
            self::PART_3_2ND_IN_OCT => self::PART_3_2ND_IN_OCT_LABLE,
        
            self::PART_3_RESIT => self::PART_3_RESIT_LABLE,
        
            self::PART_II_RE_SCHEDULED => self::PART_II_RE_SCHEDULED_LABLE,
        
            self::PART_II_PENDING => self::PART_II_PENDING_LABLE,
        
            self::PART_III_RE_ENNROLLED => self::PART_III_RE_ENNROLLED_LABLE,
        
            self::PART_III_SCHEDULED => self::PART_III_SCHEDULED_LABLE,
        
            self::PART_III_FAILED => self::PART_III_FAILED_LABLE,
        
            self::PART_III_PASSED => self::PART_III_PASSED_LABLE,
        
            self::PART_III_PENDING => self::PART_III_PENDING_LABLE,
        
            self::PART_3_RESIT_NEEDED => self::PART_3_RESIT_NEEDED_LABLE,
        
            self::PASSED => self::PASSED_LABLE,
        
            self::NOT_REGISTERATION => self::NOT_REGISTERATION_LABLE,
        
            self::PLAN_PART_3 => self::PLAN_PART_3_LABLE,
        
            self::PREPARING_FOR_PART_I => self::PREPARING_FOR_PART_I_LABLE,
        
            self::PREPARING_FOR_PART_II => self::PREPARING_FOR_PART_II_LABLE,
        
            self::PREPARING_FOR_PART_III => self::PREPARING_FOR_PART_III_LABLE,
        
            self::YET_TO_APPEAR => self::YET_TO_APPEAR_LABLE,

        ];

        return isset($types[$key]) ? $types[$key] : null;

    }
}

