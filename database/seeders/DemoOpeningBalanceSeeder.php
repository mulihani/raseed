<?php

namespace Database\Seeders;

use App\Models\InkItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoOpeningBalanceSeeder extends Seeder
{
    public function run(): void
    {
        $warehouse = Warehouse::firstOrCreate(
            ['name_en' => 'Main Warehouse'],
            ['name_ar' => 'المستودع الرئيسي', 'location' => 'HQ']
        );

        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        );

        DB::table('stock_issue_items')->delete();
        DB::table('stock_supply_items')->delete();
        DB::table('stock_transfer_items')->delete();
        DB::table('stock_issues')->delete();
        DB::table('stock_supplies')->delete();
        DB::table('stock_transfers')->delete();
        DB::table('warehouse_ink_stocks')->delete();

        app(InventoryService::class)->createSupply([
            'warehouse_id' => $warehouse->id,
            'supply_date' => now()->toDateString(),
            'notes' => 'Opening balances from attached quantity sheet',
            'items' => collect($this->quantities())
                ->map(fn (int $quantity, string $code) => [
                    'ink_item_id' => InkItem::where('ink_code', $code)->firstOrFail()->id,
                    'quantity' => $quantity,
                ])
                ->values()
                ->all(),
        ], $user->id);
    }

    private function quantities(): array
    {
        return [
            'C-EXV14 MTA' => 1,
            'C-EXV14 Pr.RITE' => 9,
            'EXV14/EXV5 SMART' => 21,
            'C-EXV14 CANON' => 1,
            'C-EXV33 MTA' => 3,
            'C-EXV33 SMART' => 6,
            'C-EXV36' => 5,
            'K-TK475' => 6,
            'MP2014' => 15,
            'EPSON-LQ690 UPC' => 10,
            'EPSON-LQ690 FULL' => 1,
            'LQ300/LQ800 FULL' => 1,
            'DR2355' => 9,
            '2052/3260' => 1,
            '2255/2055' => 11,
            '420/450' => 3,
            'DR213/223' => 1,
            '131AK' => 4,
            'CE285A/85A' => 12,
            'W1106A' => 5,
            '131AC' => 2,
            '131AY' => 2,
            '131AM' => 2,
            '226A/26A' => 4,
            '26A' => 1,
            '17A' => 16,
            'CF217A/17A' => 2,
            'Q2612/12A' => 36,
            '205A/CF530AK' => 19,
            '205A/CF531AC' => 3,
            '205A/CF532AY' => 5,
            '205A/CF533AM' => 18,
            '304A/305A/312A C' => 14,
            '304A/305A/312A Y' => 1,
            '415ABK' => 9,
            '415AK' => 8,
            '415AC' => 4,
            '415AY' => 3,
            '415AM' => 4,
            'CF289A/89A' => 10,
            'Q5949A/7553A' => 43,
            '207A/W2210AK' => 4,
            '37A' => 10,
            'CE505/CF280' => 5,
            '64A' => 2,
            '53A' => 10,
            '49A' => 10,
            '726' => 14,
            '729' => 4,
            'T-4530E' => 2,
            '207A' => 2,
            '35A' => 4,
            'TN-2260' => 3,
            'TN-3417' => 3,
            'B-TN3417' => 5,
            '3140/3155/3160' => 3,
            '201A/203AK' => 14,
            '201A/203AC' => 14,
            '201A/203AY' => 22,
            '201A/203AM' => 27,
            'SP311 RICOH' => 3,
            '103 BK' => 10,
            '103 C' => 10,
            '103 Y' => 10,
            '103 M' => 10,
            'H-650A/307A' => 1,
            'H-CE255A' => 1,
            'H-CF259A/59A' => 23,
            'B-TN273BK' => 1,
            'TN2305/660' => 5,
            'B-TN2305' => 9,
            'H-126A/130AK' => 2,
            'H-126A/130AC' => 2,
            'H-126A/130AY' => 1,
            'H-126A/130AM' => 2,
            'H-304/305/312A' => 1,
            'H-CF283A' => 11,
            '117AK' => 3,
            '117AC' => 3,
            '117AY' => 3,
            '117AM' => 3,
            'CF244A' => 6,
            'H-CRG046/CF410A' => 4,
            'H-CRG046/CF411A' => 4,
            'H-CRG046/CF412A' => 4,
            'H-CRG046/CF413A' => 4,
        ];
    }
}
