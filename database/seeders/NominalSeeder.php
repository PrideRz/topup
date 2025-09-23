<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nominal;

class NominalSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['label'=>'100M','amount'=>100,'price'=>5000,'badge'=>null],
            ['label'=>'200M','amount'=>200,'price'=>9000,'badge'=>null],
            ['label'=>'300M','amount'=>300,'price'=>13000,'badge'=>null],
            ['label'=>'400M','amount'=>400,'price'=>17000,'badge'=>null],
            ['label'=>'500M','amount'=>500,'price'=>21000,'badge'=>'HOT'],
            ['label'=>'600M','amount'=>600,'price'=>25000,'badge'=>null],
            ['label'=>'700M','amount'=>700,'price'=>29000,'badge'=>null],
            ['label'=>'800M','amount'=>800,'price'=>33000,'badge'=>null],
            ['label'=>'900M','amount'=>900,'price'=>37000,'badge'=>null],
            ['label'=>'1B (1.000M)','amount'=>1000,'price'=>40000,'badge'=>'BEST'],
        ];

        foreach ($items as $i) {
            Nominal::create($i);
        }
    }
}
