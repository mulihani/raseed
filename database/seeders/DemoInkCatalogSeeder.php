<?php

namespace Database\Seeders;

use App\Models\InkItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DemoInkCatalogSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('stock_transfer_items')->delete();
        DB::table('stock_transfers')->delete();
        DB::table('stock_issue_items')->delete();
        DB::table('stock_supply_items')->delete();
        DB::table('stock_issues')->delete();
        DB::table('stock_supplies')->delete();
        DB::table('warehouse_ink_stocks')->delete();
        InkItem::query()->forceDelete();
        Schema::enableForeignKeyConstraints();

        foreach ($this->items() as $item) {
            InkItem::create([
                'ink_code' => $item[1],
                'manufacturer' => $item[2],
                'color' => $item[0],
                'minimum_stock_alert' => 5,
                'is_active' => true,
            ]);
        }
    }

    private function items(): array
    {
        return [
            ['Black', 'C-EXV14 MTA', 'MTA'],
            ['Black', 'C-EXV14 Pr.RITE', 'Pr.RITE'],
            ['Black', 'EXV14/EXV5 SMART', 'SMART'],
            ['Black', 'C-EXV14 CANON', 'CANON'],
            ['Black', 'C-EXV33 MTA', 'MTA'],
            ['Black', 'C-EXV33 SMART', 'SMART'],
            ['Black', 'C-EXV36', 'SMART'],
            ['Black', 'K-TK475', 'Kyocera'],
            ['Black', 'MP2014', 'RICOH'],
            ['Dot Matrix', 'EPSON-LQ690 UPC', 'UPC'],
            ['Dot Matrix', 'EPSON-LQ690 FULL', 'FULLMARK'],
            ['Dot Matrix', 'LQ300/LQ800 FULL', 'FULLMARK'],
            ['DRUM', 'DR2355', 'GOSCO'],
            ['DRUM', '2052/3260', 'XEROX'],
            ['DRUM', '2255/2055', 'PQ'],
            ['DRUM', '420/450', 'S-TECH PRIME'],
            ['DRUM', 'DR213/223', 'MTA PREMIUM'],
            ['Black', '131AK', 'MTA'],
            ['Black', 'CE285A/85A', 'MTA'],
            ['Black', 'W1106A', 'MTA'],
            ['Black', '131ABK', 'HP'],
            ['Blue', '131AC', 'HP'],
            ['Yellow', '131AY', 'HP'],
            ['Red', '131AM', 'HP'],
            ['Black', '226A/26A', 'MTA'],
            ['Black', '26A', 'HP'],
            ['Black', '17A', 'HP'],
            ['Black', 'CF217A/17A', 'MTA'],
            ['Black', 'Q2612/12A', 'MTA'],
            ['Black', '205A/CF530AK', 'MTA'],
            ['Blue', '205A/CF531AC', 'MTA'],
            ['Yellow', '205A/CF532AY', 'MTA'],
            ['Red', '205A/CF533AM', 'MTA'],
            ['Black', '304A/305A/312A K', 'MTA'],
            ['Blue', '304A/305A/312A C', 'MTA'],
            ['Yellow', '304A/305A/312A Y', 'MTA'],
            ['Red', '304A/305A/312A M', 'MTA'],
            ['Black', '415ABK', 'HP'],
            ['Black', '415AK', 'MTA'],
            ['Blue', '415AC', 'MTA'],
            ['Yellow', '415AY', 'MTA'],
            ['Red', '415AM', 'MTA'],
            ['Black', 'CF289A/89A', 'MTA'],
            ['Black', 'Q5949A/7553A', 'MTA'],
            ['Black', '207A/W2210AK', 'MTA'],
            ['Blue', '207A/W2211AC', 'MTA'],
            ['Yellow', '207A/W2212AY', 'MTA'],
            ['Red', '207A/W2213AM', 'MTA'],
            ['Black', '37A', 'HP'],
            ['Black', 'CE505/CF280', 'MTA'],
            ['Black', '64A', 'HP'],
            ['Black', '53A', 'HP'],
            ['Black', '49A', 'HP'],
            ['Black', '726', 'CANON'],
            ['Black', '729', 'CANON'],
            ['Black', 'T-4530E', 'MTA'],
            ['Black', '207A', 'HP'],
            ['Black', '35A', 'HP'],
            ['Black', 'TN-2260', 'BROTHER'],
            ['Black', 'TN-3417', 'BROTHER'],
            ['Black', 'B-TN3417', 'MTA'],
            ['Black', '3140/3155/3160', 'XEROX'],
            ['Black', '201A/203AK', 'MTA'],
            ['Blue', '201A/203AC', 'MTA'],
            ['Yellow', '201A/203AY', 'MTA'],
            ['Red', '201A/203AM', 'MTA'],
            ['Black', 'SP311 RICOH', 'MTA'],
            ['Black', '103 BK', 'EPSON'],
            ['Blue', '103 C', 'EPSON'],
            ['Yellow', '103 Y', 'EPSON'],
            ['Red', '103 M', 'EPSON'],
            ['Black', 'H-650A/307A', 'MTA'],
            ['Black', 'H-CE255A', 'MTA'],
            ['Black', 'H-CF259A/59A', 'MTA'],
            ['Black', 'B-TN273BK', 'MTA'],
            ['Black', 'TN2305/660', 'GOSCO'],
            ['Black', 'B-TN2305', 'MTA'],
            ['Black', 'H-126A/130AK', 'MTA'],
            ['Blue', 'H-126A/130AC', 'MTA'],
            ['Yellow', 'H-126A/130AY', 'MTA'],
            ['Red', 'H-126A/130AM', 'MTA'],
            ['Black', 'H-304/305/312A', 'MTA'],
            ['Black', 'H-CF283A', 'MTA'],
            ['Black', '117AK', 'MTA'],
            ['Blue', '117AC', 'MTA'],
            ['Yellow', '117AY', 'MTA'],
            ['Red', '117AM', 'MTA'],
            ['Black', 'CF244A', 'MTA'],
            ['Black', 'H-CRG046/CF410A', 'MTA'],
            ['Blue', 'H-CRG046/CF411A', 'MTA'],
            ['Yellow', 'H-CRG046/CF412A', 'MTA'],
            ['Red', 'H-CRG046/CF413A', 'MTA'],
        ];
    }
}
