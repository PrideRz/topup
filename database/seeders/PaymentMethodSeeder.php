<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $methods = [
            ['name'=>'QRIS','status'=>'active','badge'=>null],
            ['name'=>'ShopeePay','status'=>'coming_soon','badge'=>null],
            ['name'=>'DANA','status'=>'coming_soon','badge'=>null],
            ['name'=>'GoPay','status'=>'coming_soon','badge'=>null],
        ];

        foreach ($methods as $m) {
            PaymentMethod::create($m);
        }
    }
}
