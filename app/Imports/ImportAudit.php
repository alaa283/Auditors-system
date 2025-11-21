<?php

namespace App\Imports;

use App\Models\Factory;
use App\Models\Client;
use App\Models\User;
use App\Models\LeadAuditor;
use App\Models\AuditProgram;

use App\Models\FindingAdded;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportAudit implements ToCollection, ToModel
{
    /**
    * @param Collection $collection
    */

    private $num = 0;

    public function collection(Collection $collection)
    {
        //
    }

    public function model(array $row)
    {
        $this->num++;

        if($this-> num > 1)
        {
            $factory = Factory::where('name', $row[1])->first();
            $client = Client::where('name', $row[2])->first();
            $auditor = User::where('name', $row[5])->first();
            $audit_scope = LeadAuditor::where('name', $row[6])->first();
            $audit_protocol = AuditProgram::where('name', $row[7])->first();
            
            $finding_added = new FindingAdded();
            $finding_added->code = $row[0];
            $finding_added->id_factory = $factory->id;
            $finding_added->client = $client->id;
            $finding_added->start_date  = $row[3];
            $finding_added->end_date  = $row[4];
            $finding_added->id_auditor  = $auditor->id;
            $finding_added->audit_scope  = $audit_scope->id;
            $finding_added->audit_protocol  = $audit_protocol->id;
            $finding_added->save();
        }
    }
}
