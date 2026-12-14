<?php

namespace App\Models;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    public const UNITS = [
        'pcs' => 'Piece',
        'kg' => 'Kilogram',
        'g' => 'Gram',
        'l' => 'Liter',
        'ml' => 'Milliliter',
        'box' => 'Box',
        'pack' => 'Pack',
        'dozen' => 'Dozen',
        'meter' => 'Meter',
    ];

    protected $fillable = [
        'workspace_id',
        'user_id',
        'item_category_id',
        'vendor_id',
        'name',
        'sku',
        'barcode',
        'description',
        'unit',
        'cost_price',
        'retail_price',
        'wholesale_price',
        'discount_type',
        'discount_value',
        'wholesale_discount_type',
        'wholesale_discount_value',
        'tax_rate',
        'tax_inclusive',
        'stock_qty',
        'low_stock',
        'track_stock',
        'status',
    ];

    protected $casts = [
        'cost_price' => 'float',
        'retail_price' => 'float',
        'wholesale_price' => 'float',
        'discount_value' => 'float',
        'wholesale_discount_value' => 'float',
        'tax_rate' => 'float',
        'tax_inclusive' => 'boolean',
        'stock_qty' => 'float',
        'low_stock' => 'float',
        'track_stock' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function photos()
    {
        return $this->hasMany(ItemPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function editPayload(): array
    {
        $this->loadMissing('photos');

        return [
            'id' => $this->id,
            'item_category_id' => $this->item_category_id,
            'vendor_id' => $this->vendor_id,
            'name' => $this->name,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'description' => $this->description,
            'unit' => $this->unit,
            'cost_price' => $this->cost_price,
            'retail_price' => $this->retail_price,
            'wholesale_price' => $this->wholesale_price,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value,
            'wholesale_discount_type' => $this->wholesale_discount_type,
            'wholesale_discount_value' => $this->wholesale_discount_value,
            'tax_rate' => $this->tax_rate,
            'tax_inclusive' => $this->tax_inclusive,
            'stock_qty' => $this->stock_qty,
            'low_stock' => $this->low_stock,
            'track_stock' => $this->track_stock,
            'status' => $this->status,
            'photos' => $this->photos->map(function ($photo) {
                return [
                    'id' => $photo->id,
                    'url' => asset($photo->path),
                ];
            })->values()->all(),
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function qrPayload(): string
    {
        return route('items.show', $this->id);
    }

    public function qrRelativePath(): string
    {
        return 'web/uploads/item_qr/' . $this->id . '.svg';
    }

    public function ensureQrCode(): string
    {
        $relative = $this->qrRelativePath();
        $full = public_path($relative);
        $directory = dirname($full);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $renderer = new ImageRenderer(
            new RendererStyle(320, 4),
            new SvgImageBackEnd()
        );
        (new Writer($renderer))->writeFile($this->qrPayload(), $full);

        return $relative;
    }

    public static function saleAmount($price, $type, $value): float
    {
        $price = (float) $price;
        $value = max(0, (float) $value);
        if ($type === 'percent') {
            $value = min(100, $value);
            return round(max(0, $price - ($price * $value / 100)), 2);
        }
        if ($type === 'fixed') {
            return round(max(0, $price - $value), 2);
        }
        return round($price, 2);
    }

    public function retailSaleAmount(): float
    {
        return self::saleAmount($this->retail_price, $this->discount_type, $this->discount_value);
    }

    public function wholesaleSaleAmount(): float
    {
        return self::saleAmount($this->wholesale_price, $this->wholesale_discount_type, $this->wholesale_discount_value);
    }

    public function saleUnitPrice(): float
    {
        return $this->amountDue($this->retailSaleAmount());
    }

    public function pickerPayload(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'unit' => $this->unitLabel(),
            'price' => $this->saleUnitPrice(),
            'stock' => $this->track_stock ? (float) $this->stock_qty : null,
            'track_stock' => (bool) $this->track_stock,
        ];
    }

    public function amountDue(float $sale): float
    {
        if ($this->tax_inclusive || (float) $this->tax_rate <= 0) {
            return round($sale, 2);
        }
        return round($sale + ($sale * (float) $this->tax_rate / 100), 2);
    }

    public function isLowStock(): bool
    {
        return $this->track_stock && (float) $this->stock_qty <= (float) $this->low_stock;
    }

    public function unitLabel(): string
    {
        return self::UNITS[$this->unit] ?? $this->unit;
    }
}
