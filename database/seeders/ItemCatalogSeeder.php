<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Vendor;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class ItemCatalogSeeder extends Seeder
{
    public function run()
    {
        $workspaces = Workspace::all();
        if ($workspaces->isEmpty()) {
            $this->command?->warn('No workspaces found. Create a workspace before seeding items.');
            return;
        }

        foreach ($workspaces as $workspace) {
            $createdCategories = 0;
            $createdItems = 0;
            $vendorIds = Vendor::where('workspace_id', $workspace->id)->orderBy('id')->pluck('id');

            foreach ($this->catalog() as $categorySeed) {
                $category = ItemCategory::where('workspace_id', $workspace->id)
                    ->where('name', $categorySeed['name'])
                    ->first();

                if (!$category) {
                    $category = ItemCategory::create([
                        'workspace_id' => $workspace->id,
                        'user_id' => $workspace->user_id,
                        'name' => $categorySeed['name'],
                        'description' => $categorySeed['description'],
                        'status' => $categorySeed['status'],
                    ]);
                    $createdCategories++;
                }

                foreach ($categorySeed['items'] as $index => $itemSeed) {
                    $sku = $itemSeed['sku'];
                    $exists = Item::where('workspace_id', $workspace->id)
                        ->where('sku', $sku)
                        ->exists();
                    if ($exists) {
                        continue;
                    }

                    $retail = $itemSeed['retail'];
                    $wholesale = $itemSeed['wholesale'];
                    $discount = $this->discount($retail, $index);
                    $wholesaleDiscount = $this->discount($wholesale, $index + 3);

                    Item::create([
                        'workspace_id' => $workspace->id,
                        'user_id' => $workspace->user_id,
                        'item_category_id' => $category->id,
                        'vendor_id' => $vendorIds->isEmpty() ? null : $vendorIds[$index % $vendorIds->count()],
                        'name' => $itemSeed['name'],
                        'sku' => $sku,
                        'barcode' => $itemSeed['barcode'],
                        'description' => $itemSeed['description'],
                        'unit' => $itemSeed['unit'],
                        'cost_price' => $itemSeed['cost'],
                        'retail_price' => $retail,
                        'wholesale_price' => $wholesale,
                        'discount_type' => $discount['type'],
                        'discount_value' => $discount['value'],
                        'wholesale_discount_type' => $wholesaleDiscount['type'],
                        'wholesale_discount_value' => $wholesaleDiscount['value'],
                        'tax_rate' => $itemSeed['tax'],
                        'tax_inclusive' => $itemSeed['tax_inclusive'],
                        'stock_qty' => $itemSeed['stock'],
                        'low_stock' => $itemSeed['low_stock'],
                        'track_stock' => $itemSeed['track_stock'],
                        'status' => $itemSeed['status'],
                    ]);
                    $createdItems++;
                }
            }

            $this->command?->info($workspace->name . ': ' . $createdCategories . ' categories, ' . $createdItems . ' items.');
        }
    }

    private function discount($price, $index)
    {
        $mode = $index % 5;
        if ($mode === 1) {
            return ['type' => 'percent', 'value' => 10];
        }
        if ($mode === 2) {
            $amount = min(round($price * 0.05, 2), $price);
            return ['type' => 'fixed', 'value' => $amount];
        }

        return ['type' => 'none', 'value' => 0];
    }

    private function catalog()
    {
        return [
            [
                'name' => 'Beverages',
                'description' => 'Bottled drinks, juices, and water.',
                'status' => 'active',
                'items' => [
                    $this->item('Mineral Water 500ml', 'BEV-001', '8901000000011', 'ml', 18, 35, 28, 120, 20, 5, false, true, 'active', 'Still water, 500 ml bottle.'),
                    $this->item('Orange Juice 1L', 'BEV-002', '8901000000012', 'l', 90, 160, 130, 40, 8, 5, false, true, 'active', 'Chilled orange juice.'),
                    $this->item('Cola Can 330ml', 'BEV-003', '8901000000013', 'pcs', 40, 80, 60, 96, 24, 17, true, true, 'active', 'Carbonated soft drink.'),
                    $this->item('Green Tea Box', 'BEV-004', '8901000000014', 'box', 180, 320, 260, 18, 4, 5, false, true, 'active', '20 tea bags.'),
                    $this->item('Energy Drink', 'BEV-005', '8901000000015', 'pcs', 70, 140, 110, 6, 12, 17, false, true, 'inactive', '250 ml energy drink.'),
                ],
            ],
            [
                'name' => 'Bakery',
                'description' => 'Bread, buns, and packed bakery goods.',
                'status' => 'active',
                'items' => [
                    $this->item('White Bread', 'BAK-001', '8901000000021', 'pcs', 45, 80, 65, 30, 8, 0, false, true, 'active', 'Sliced white loaf.'),
                    $this->item('Whole Wheat Bread', 'BAK-002', '8901000000022', 'pcs', 55, 95, 75, 22, 6, 0, false, true, 'active', 'Sliced wheat loaf.'),
                    $this->item('Burger Buns 4pc', 'BAK-003', '8901000000023', 'pack', 60, 110, 90, 15, 4, 5, false, true, 'active', 'Pack of four buns.'),
                    $this->item('Croissant', 'BAK-004', '8901000000024', 'pcs', 35, 70, 55, 9, 6, 5, true, true, 'active', 'Butter croissant.'),
                    $this->item('Garlic Bread', 'BAK-005', '8901000000025', 'pcs', 50, 90, 70, 3, 5, 5, false, true, 'active', 'Ready to heat.'),
                ],
            ],
            [
                'name' => 'Dairy',
                'description' => 'Milk, cheese, yogurt, and eggs.',
                'status' => 'active',
                'items' => [
                    $this->item('Full Cream Milk 1L', 'DAI-001', '8901000000031', 'l', 110, 180, 150, 48, 10, 5, false, true, 'active', 'Fresh full cream milk.'),
                    $this->item('Cheddar Cheese 200g', 'DAI-002', '8901000000032', 'pack', 220, 380, 310, 16, 4, 5, false, true, 'active', 'Block cheddar.'),
                    $this->item('Plain Yogurt 400g', 'DAI-003', '8901000000033', 'pcs', 70, 130, 105, 25, 6, 5, true, true, 'active', 'Unsweetened yogurt.'),
                    $this->item('Eggs Dozen', 'DAI-004', '8901000000034', 'dozen', 180, 280, 230, 20, 5, 0, false, true, 'active', 'Farm eggs, 12 pieces.'),
                    $this->item('Butter 250g', 'DAI-005', '8901000000035', 'pack', 240, 420, 340, 11, 3, 5, false, true, 'active', 'Salted butter.'),
                ],
            ],
            [
                'name' => 'Grocery',
                'description' => 'Rice, flour, oil, and pantry staples.',
                'status' => 'active',
                'items' => [
                    $this->item('Basmati Rice 5kg', 'GRO-001', '8901000000041', 'kg', 900, 1450, 1200, 18, 4, 0, false, true, 'active', 'Long grain basmati.'),
                    $this->item('Wheat Flour 2kg', 'GRO-002', '8901000000042', 'kg', 160, 260, 210, 32, 6, 0, false, true, 'active', 'All purpose flour.'),
                    $this->item('Sunflower Oil 1L', 'GRO-003', '8901000000043', 'l', 280, 460, 380, 14, 3, 5, false, true, 'active', 'Cooking oil.'),
                    $this->item('White Sugar 1kg', 'GRO-004', '8901000000044', 'kg', 90, 150, 120, 40, 8, 0, false, true, 'active', 'Granulated sugar.'),
                    $this->item('Iodized Salt 800g', 'GRO-005', '8901000000045', 'pack', 25, 45, 35, 50, 10, 0, false, true, 'active', 'Table salt.'),
                    $this->item('Red Lentils 1kg', 'GRO-006', '8901000000046', 'kg', 180, 290, 240, 7, 4, 0, false, true, 'inactive', 'Split red lentils.'),
                ],
            ],
            [
                'name' => 'Snacks',
                'description' => 'Chips, biscuits, and packed snacks.',
                'status' => 'active',
                'items' => [
                    $this->item('Potato Chips 50g', 'SNK-001', '8901000000051', 'pack', 25, 50, 40, 80, 20, 17, true, true, 'active', 'Salted potato chips.'),
                    $this->item('Chocolate Biscuit', 'SNK-002', '8901000000052', 'pack', 40, 80, 65, 36, 8, 17, true, true, 'active', 'Cream biscuit pack.'),
                    $this->item('Mixed Nuts 150g', 'SNK-003', '8901000000053', 'pack', 220, 380, 310, 12, 3, 5, false, true, 'active', 'Roasted mixed nuts.'),
                    $this->item('Popcorn 30g', 'SNK-004', '8901000000054', 'pcs', 20, 40, 30, 4, 10, 17, false, true, 'active', 'Butter popcorn.'),
                ],
            ],
            [
                'name' => 'Household',
                'description' => 'Cleaning supplies and paper goods.',
                'status' => 'active',
                'items' => [
                    $this->item('Dish Soap 500ml', 'HHD-001', '8901000000061', 'ml', 80, 150, 120, 22, 5, 17, false, true, 'active', 'Lemon dish soap.'),
                    $this->item('Laundry Powder 1kg', 'HHD-002', '8901000000062', 'kg', 160, 280, 230, 19, 4, 17, false, true, 'active', 'Machine wash powder.'),
                    $this->item('Tissue Box', 'HHD-003', '8901000000063', 'box', 70, 130, 100, 28, 6, 5, false, true, 'active', 'Facial tissues, 200 sheets.'),
                    $this->item('Trash Bags 20pc', 'HHD-004', '8901000000064', 'pack', 90, 160, 130, 15, 4, 17, true, true, 'active', 'Medium trash bags.'),
                    $this->item('Glass Cleaner', 'HHD-005', '8901000000065', 'pcs', 110, 190, 155, 0, 0, 17, false, false, 'active', 'Spray glass cleaner. Stock is not tracked.'),
                ],
            ],
            [
                'name' => 'Personal Care',
                'description' => 'Soap, shampoo, and daily care.',
                'status' => 'active',
                'items' => [
                    $this->item('Bath Soap', 'PER-001', '8901000000071', 'pcs', 30, 60, 45, 40, 10, 17, true, true, 'active', 'Herbal bath soap.'),
                    $this->item('Shampoo 200ml', 'PER-002', '8901000000072', 'ml', 140, 250, 200, 18, 4, 17, false, true, 'active', 'Daily shampoo.'),
                    $this->item('Toothpaste', 'PER-003', '8901000000073', 'pcs', 55, 110, 85, 26, 6, 17, false, true, 'active', 'Fluoride toothpaste.'),
                    $this->item('Hand Sanitizer 100ml', 'PER-004', '8901000000074', 'pcs', 45, 90, 70, 2, 8, 5, false, true, 'active', 'Low stock sample.'),
                ],
            ],
            [
                'name' => 'Seasonal',
                'description' => 'Items kept for a short season.',
                'status' => 'inactive',
                'items' => [
                    $this->item('Gift Hamper', 'SEA-001', '8901000000081', 'box', 800, 1500, 1200, 5, 1, 5, false, true, 'inactive', 'Assorted gift box.'),
                    $this->item('Party Cups 50pc', 'SEA-002', '8901000000082', 'pack', 90, 160, 130, 10, 2, 17, false, true, 'inactive', 'Disposable cups.'),
                ],
            ],
        ];
    }

    private function item($name, $sku, $barcode, $unit, $cost, $retail, $wholesale, $stock, $lowStock, $tax, $taxInclusive, $trackStock, $status, $description)
    {
        return [
            'name' => $name,
            'sku' => $sku,
            'barcode' => $barcode,
            'unit' => $unit,
            'cost' => $cost,
            'retail' => $retail,
            'wholesale' => $wholesale,
            'stock' => $stock,
            'low_stock' => $lowStock,
            'tax' => $tax,
            'tax_inclusive' => $taxInclusive,
            'track_stock' => $trackStock,
            'status' => $status,
            'description' => $description,
        ];
    }
}
