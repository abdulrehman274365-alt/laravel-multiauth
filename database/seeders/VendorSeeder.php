<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Vendor;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run()
    {
        $workspaces = Workspace::all();
        if ($workspaces->isEmpty()) {
            $this->command?->warn('No workspaces found. Create a workspace before seeding vendors.');
            return;
        }

        foreach ($workspaces as $workspace) {
            $created = 0;
            foreach ($this->vendors() as $seed) {
                $exists = Vendor::where('workspace_id', $workspace->id)
                    ->where('company_name', $seed['company_name'])
                    ->exists();
                if ($exists) {
                    continue;
                }

                Vendor::create(array_merge($seed, [
                    'workspace_id' => $workspace->id,
                    'user_id' => $workspace->user_id,
                ]));
                $created++;
            }

            $vendorIds = Vendor::where('workspace_id', $workspace->id)->orderBy('id')->pluck('id');
            $assigned = 0;
            if ($vendorIds->isNotEmpty()) {
                Item::where('workspace_id', $workspace->id)
                    ->whereNull('vendor_id')
                    ->orderBy('id')
                    ->get()
                    ->each(function (Item $item, $index) use ($vendorIds, &$assigned) {
                        $item->vendor_id = $vendorIds[$index % $vendorIds->count()];
                        $item->save();
                        $assigned++;
                    });
            }

            $this->command?->info($workspace->name . ': ' . $created . ' vendors, ' . $assigned . ' items assigned.');
        }
    }

    private function vendors(): array
    {
        return [
            [
                'company_name' => 'Fresh Farms Supply',
                'contact_email' => 'orders@freshfarms.example',
                'contact_no' => '0300-1112233',
                'contact_person_name' => 'Ayesha Khan',
                'contact_person_number' => '0301-4455667',
                'contact_person_email' => 'ayesha@freshfarms.example',
                'contact_source' => 'Website',
            ],
            [
                'company_name' => 'Metro Wholesale Co.',
                'contact_email' => 'sales@metrowholesale.example',
                'contact_no' => '042-35789001',
                'contact_person_name' => 'Hassan Raza',
                'contact_person_number' => '0321-7788990',
                'contact_person_email' => 'hassan@metrowholesale.example',
                'contact_source' => 'Referral',
            ],
            [
                'company_name' => 'Harbor Goods',
                'contact_email' => 'hello@harborgoods.example',
                'contact_no' => '021-34567890',
                'contact_person_name' => 'Sara Malik',
                'contact_person_number' => '0333-2211009',
                'contact_person_email' => 'sara@harborgoods.example',
                'contact_source' => 'Trade show',
            ],
            [
                'company_name' => 'City Distributors',
                'contact_email' => 'desk@citydistributors.example',
                'contact_no' => '051-2345678',
                'contact_person_name' => 'Bilal Ahmed',
                'contact_person_number' => '0345-6677889',
                'contact_person_email' => 'bilal@citydistributors.example',
                'contact_source' => 'Phone inquiry',
            ],
            [
                'company_name' => 'Northline Packaging',
                'contact_email' => 'supply@northline.example',
                'contact_no' => '042-11122233',
                'contact_person_name' => 'Nadia Iqbal',
                'contact_person_number' => '0302-5566778',
                'contact_person_email' => 'nadia@northline.example',
                'contact_source' => 'Email',
            ],
            [
                'company_name' => 'BrightLeaf Imports',
                'contact_email' => 'trade@brightleaf.example',
                'contact_no' => '021-39876540',
                'contact_person_name' => 'Omar Farooq',
                'contact_person_number' => '0312-9900112',
                'contact_person_email' => 'omar@brightleaf.example',
                'contact_source' => 'Walk-in',
            ],
        ];
    }
}
