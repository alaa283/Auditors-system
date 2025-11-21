<?php

namespace App\Imports;

use App\Models\Factory;
use App\Models\Country;
use App\Models\City;
use App\Models\Industry;
use App\Models\Client;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportFactory implements ToCollection, ToModel
{
    /**
    * @param Collection $collection
    */

    private $num = 0;

    public function collection(Collection $collection)
    {
        //

        // dd($collection);
    }

    public function model(array $row)
    {
        $this->num++;

        if($this-> num > 1)
        {
            $country = Country::where('name', $row[1])->first();
            $industry = Industry::where('name', $row[3])->first();
            $city = City::where('name', $row[4])->first();
            $client = Client::where('name', $row[5])->first();
            
            $factory = new Factory();
            $factory->name = $row[0];
            $factory->country = $country->id;
            $factory->number_workers = $row[2];
            $factory->industry  = $industry->id;
            $factory->id_city  = $city->id;
            $factory->client  = $client->id;
            $factory->save();
        }
    }
}
