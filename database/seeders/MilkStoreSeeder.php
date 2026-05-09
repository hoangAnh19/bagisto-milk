<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MilkStoreSeeder extends Seeder
{
    protected array $attributeTypeFields = [
        'text' => 'text_value',
        'textarea' => 'text_value',
        'price' => 'float_value',
        'boolean' => 'boolean_value',
        'select' => 'integer_value',
        'multiselect' => 'text_value',
        'datetime' => 'datetime_value',
        'date' => 'date_value',
        'file' => 'text_value',
        'image' => 'text_value',
        'checkbox' => 'text_value',
    ];

    protected array $systemAttributeCodes = [
        'product_number',
        'name',
        'url_key',
        'short_description',
        'description',
        'new',
        'featured',
        'status',
        'visible_individually',
        'price',
        'special_price',
        'special_price_from',
        'special_price_to',
        'weight',
        'brand',
        'manage_stock',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $now = Carbon::now();
            $locale = 'en';
            $channel = 'default';
            $channelId = DB::table('channels')->where('code', $channel)->value('id') ?? 1;
            $inventorySourceId = DB::table('inventory_sources')->value('id') ?? 1;
            $familyId = DB::table('attribute_families')->where('code', 'default')->value('id') ?? 1;

            $categories = $this->seedCategories($now, $locale);
            $customAttributes = $this->seedMilkAttributes($now, $locale, $familyId);
            $brandOptions = $this->seedAttributeOptions('brand', [
                'Vinamilk',
                'TH true MILK',
                'Nutifood',
                'Abbott',
                'Ensure',
                'Nestle',
            ], $locale);

            $ageOptions = $this->seedAttributeOptions('milk_age_group', [
                '0-6 tháng',
                '6-12 tháng',
                '1-3 tuổi',
                'Mẹ bầu',
                'Người lớn',
                'Người cao tuổi',
            ], $locale);

            $flavorOptions = $this->seedAttributeOptions('milk_flavor', [
                'Vani',
                'Socola',
                'Ít đường',
                'Không đường',
                'Nguyên chất',
            ], $locale);

            $originOptions = $this->seedAttributeOptions('milk_origin', [
                'Việt Nam',
                'Hoa Kỳ',
                'Úc',
                'New Zealand',
                'Đức',
            ], $locale);

            $products = [
                [
                    'sku' => 'MILK-VNM-OPTIMUM-900',
                    'name' => 'Sữa bột Vinamilk Optimum Gold 900g',
                    'category' => 'sua-bot',
                    'brand' => 'Vinamilk',
                    'age' => '1-3 tuổi',
                    'package_weight' => '900g',
                    'flavor' => 'Vani',
                    'origin' => 'Việt Nam',
                    'expiry' => '18 tháng',
                    'price' => 385000,
                    'qty' => 80,
                    'weight' => 0.9,
                    'featured' => 1,
                ],
                [
                    'sku' => 'MILK-TH-FRESH-1L',
                    'name' => 'Sữa tươi TH true MILK ít đường 1L',
                    'category' => 'sua-tuoi',
                    'brand' => 'TH true MILK',
                    'age' => 'Người lớn',
                    'package_weight' => '1L',
                    'flavor' => 'Ít đường',
                    'origin' => 'Việt Nam',
                    'expiry' => '6 tháng',
                    'price' => 39000,
                    'qty' => 150,
                    'weight' => 1,
                    'featured' => 1,
                ],
                [
                    'sku' => 'MILK-NUTI-GROWPLUS-900',
                    'name' => 'Sữa bột Nutifood GrowPLUS+ 900g',
                    'category' => 'sua-cho-be',
                    'brand' => 'Nutifood',
                    'age' => '1-3 tuổi',
                    'package_weight' => '900g',
                    'flavor' => 'Vani',
                    'origin' => 'Việt Nam',
                    'expiry' => '18 tháng',
                    'price' => 365000,
                    'qty' => 65,
                    'weight' => 0.9,
                    'featured' => 1,
                ],
                [
                    'sku' => 'MILK-ABBOTT-PEDIASURE-850',
                    'name' => 'Sữa bột Abbott PediaSure 850g',
                    'category' => 'sua-cho-be',
                    'brand' => 'Abbott',
                    'age' => '1-3 tuổi',
                    'package_weight' => '850g',
                    'flavor' => 'Vani',
                    'origin' => 'Hoa Kỳ',
                    'expiry' => '24 tháng',
                    'price' => 690000,
                    'qty' => 45,
                    'weight' => 0.85,
                    'featured' => 0,
                ],
                [
                    'sku' => 'MILK-ENSURE-GOLD-850',
                    'name' => 'Sữa bột Ensure Gold 850g',
                    'category' => 'sua-nguoi-lon-tuoi',
                    'brand' => 'Ensure',
                    'age' => 'Người cao tuổi',
                    'package_weight' => '850g',
                    'flavor' => 'Vani',
                    'origin' => 'Hoa Kỳ',
                    'expiry' => '24 tháng',
                    'price' => 835000,
                    'qty' => 40,
                    'weight' => 0.85,
                    'featured' => 1,
                ],
                [
                    'sku' => 'MILK-NESTLE-MOM-900',
                    'name' => 'Sữa bột Nestle Mom 900g',
                    'category' => 'sua-cho-me-bau',
                    'brand' => 'Nestle',
                    'age' => 'Mẹ bầu',
                    'package_weight' => '900g',
                    'flavor' => 'Socola',
                    'origin' => 'New Zealand',
                    'expiry' => '18 tháng',
                    'price' => 425000,
                    'qty' => 55,
                    'weight' => 0.9,
                    'featured' => 0,
                ],
                [
                    'sku' => 'MILK-VNM-SOY-1L',
                    'name' => 'Sữa hạt Vinamilk Super Nut 1L',
                    'category' => 'sua-hat',
                    'brand' => 'Vinamilk',
                    'age' => 'Người lớn',
                    'package_weight' => '1L',
                    'flavor' => 'Nguyên chất',
                    'origin' => 'Việt Nam',
                    'expiry' => '9 tháng',
                    'price' => 52000,
                    'qty' => 120,
                    'weight' => 1,
                    'featured' => 0,
                ],
                [
                    'sku' => 'MILK-ABBOTT-SIMILAC-900',
                    'name' => 'Sữa bột Abbott Similac 900g',
                    'category' => 'sua-bot',
                    'brand' => 'Abbott',
                    'age' => '6-12 tháng',
                    'package_weight' => '900g',
                    'flavor' => 'Vani',
                    'origin' => 'Hoa Kỳ',
                    'expiry' => '24 tháng',
                    'price' => 625000,
                    'qty' => 50,
                    'weight' => 0.9,
                    'featured' => 0,
                ],
            ];

            foreach ($products as $productData) {
                $productId = $this->seedProduct($productData, $now, $familyId, $channelId, $inventorySourceId);

                DB::table('product_categories')->updateOrInsert([
                    'product_id' => $productId,
                    'category_id' => $categories[$productData['category']],
                ]);

                $values = $this->productAttributeValues($productData, $brandOptions, $ageOptions, $flavorOptions, $originOptions);

                foreach ($values as $code => $value) {
                    $this->saveAttributeValue($productId, $code, $value, $locale, $channel);
                }
            }
        });
    }

    protected function seedCategories(Carbon $now, string $locale): array
    {
        $categories = [
            'sua-bot' => ['Sữa bột', 'Dinh dưỡng công thức cho trẻ em, mẹ bầu và người lớn.'],
            'sua-tuoi' => ['Sữa tươi', 'Sữa tươi thanh trùng, tiệt trùng và các lựa chọn ít đường.'],
            'sua-hat' => ['Sữa hạt', 'Sữa từ hạt, đậu nành và ngũ cốc cho lối sống cân bằng.'],
            'sua-cho-be' => ['Sữa cho bé', 'Sữa dinh dưỡng theo từng giai đoạn phát triển của trẻ.'],
            'sua-cho-me-bau' => ['Sữa cho mẹ bầu', 'Sản phẩm bổ sung dưỡng chất cho mẹ trong thai kỳ.'],
            'sua-nguoi-lon-tuoi' => ['Sữa người lớn tuổi', 'Dinh dưỡng hỗ trợ sức khỏe xương khớp và tim mạch.'],
        ];

        $ids = [];

        foreach ($categories as $slug => [$name, $description]) {
            $existingId = DB::table('category_translations')
                ->where('slug', $slug)
                ->value('category_id');

            if ($existingId) {
                $ids[$slug] = $existingId;

                continue;
            }

            $rootRight = DB::table('categories')->where('id', 1)->value('_rgt');

            $categoryId = DB::table('categories')->insertGetId([
                'position' => count($ids) + 1,
                'logo_path' => null,
                'status' => 1,
                'display_mode' => 'products_and_description',
                '_lft' => $rootRight,
                '_rgt' => $rootRight + 1,
                'parent_id' => 1,
                'additional' => null,
                'banner_path' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('categories')->where('id', 1)->update([
                '_rgt' => $rootRight + 2,
                'updated_at' => $now,
            ]);

            DB::table('category_translations')->insert([
                'category_id' => $categoryId,
                'name' => $name,
                'slug' => $slug,
                'url_path' => $slug,
                'description' => $description,
                'meta_title' => $name,
                'meta_description' => $description,
                'meta_keywords' => Str::replace('-', ', ', $slug),
                'locale_id' => null,
                'locale' => $locale,
            ]);

            $ids[$slug] = $categoryId;
        }

        return $ids;
    }

    protected function seedMilkAttributes(Carbon $now, string $locale, int $familyId): array
    {
        $attributes = [
            'milk_age_group' => ['Độ tuổi sử dụng', 'select', 31],
            'milk_package_weight' => ['Trọng lượng / dung tích', 'text', 32],
            'milk_flavor' => ['Hương vị', 'select', 33],
            'milk_origin' => ['Xuất xứ', 'select', 34],
            'milk_expiry' => ['Hạn sử dụng', 'text', 35],
        ];

        $generalGroupId = DB::table('attribute_groups')
            ->where('attribute_family_id', $familyId)
            ->where('code', 'general')
            ->value('id');

        $ids = [];

        foreach ($attributes as $code => [$name, $type, $position]) {
            $attributeId = DB::table('attributes')->where('code', $code)->value('id');

            if (! $attributeId) {
                $attributeId = DB::table('attributes')->insertGetId([
                    'code' => $code,
                    'admin_name' => $name,
                    'type' => $type,
                    'swatch_type' => null,
                    'validation' => null,
                    'regex' => null,
                    'position' => $position,
                    'is_required' => 0,
                    'is_unique' => 0,
                    'is_filterable' => $type === 'select' ? 1 : 0,
                    'is_comparable' => 1,
                    'is_configurable' => 0,
                    'is_user_defined' => 1,
                    'is_visible_on_front' => 1,
                    'value_per_locale' => 0,
                    'value_per_channel' => 0,
                    'default_value' => null,
                    'enable_wysiwyg' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('attribute_translations')->insert([
                    'attribute_id' => $attributeId,
                    'locale' => $locale,
                    'name' => $name,
                ]);
            }

            if ($generalGroupId) {
                DB::table('attribute_group_mappings')->updateOrInsert([
                    'attribute_id' => $attributeId,
                    'attribute_group_id' => $generalGroupId,
                ], [
                    'position' => $position,
                ]);
            }

            $ids[$code] = $attributeId;
        }

        return $ids;
    }

    protected function seedAttributeOptions(string $attributeCode, array $labels, string $locale): array
    {
        $attributeId = DB::table('attributes')->where('code', $attributeCode)->value('id');

        if (! $attributeId) {
            return [];
        }

        $ids = [];

        foreach ($labels as $index => $label) {
            $optionId = DB::table('attribute_options')
                ->where('attribute_id', $attributeId)
                ->where('admin_name', $label)
                ->value('id');

            if (! $optionId) {
                $optionId = DB::table('attribute_options')->insertGetId([
                    'attribute_id' => $attributeId,
                    'admin_name' => $label,
                    'sort_order' => $index + 1,
                    'swatch_value' => null,
                ]);
            }

            DB::table('attribute_option_translations')->updateOrInsert([
                'attribute_option_id' => $optionId,
                'locale' => $locale,
            ], [
                'label' => $label,
            ]);

            $ids[$label] = $optionId;
        }

        return $ids;
    }

    protected function seedProduct(array $data, Carbon $now, int $familyId, int $channelId, int $inventorySourceId): int
    {
        $productId = DB::table('products')->where('sku', $data['sku'])->value('id');

        if (! $productId) {
            $productId = DB::table('products')->insertGetId([
                'sku' => $data['sku'],
                'type' => 'simple',
                'parent_id' => null,
                'attribute_family_id' => $familyId,
                'additional' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            DB::table('products')->where('id', $productId)->update([
                'type' => 'simple',
                'attribute_family_id' => $familyId,
                'updated_at' => $now,
            ]);
        }

        DB::table('product_channels')->updateOrInsert([
            'product_id' => $productId,
            'channel_id' => $channelId,
        ]);

        DB::table('product_inventories')->updateOrInsert([
            'product_id' => $productId,
            'inventory_source_id' => $inventorySourceId,
            'vendor_id' => 0,
        ], [
            'qty' => $data['qty'],
        ]);

        return $productId;
    }

    protected function productAttributeValues(array $data, array $brandOptions, array $ageOptions, array $flavorOptions, array $originOptions): array
    {
        $urlKey = Str::slug($data['name']);
        $description = $data['name'].' chính hãng, phù hợp cho nhóm '.$data['age'].', đóng gói '.$data['package_weight'].', xuất xứ '.$data['origin'].'.';

        return [
            'product_number' => $data['sku'],
            'name' => $data['name'],
            'url_key' => $urlKey,
            'short_description' => $description,
            'description' => '<p>'.$description.'</p><p>Sản phẩm được phân loại rõ theo độ tuổi, hương vị và tồn kho để thuận tiện mua sắm.</p>',
            'new' => 1,
            'featured' => $data['featured'],
            'status' => 1,
            'visible_individually' => 1,
            'price' => $data['price'],
            'special_price' => null,
            'special_price_from' => null,
            'special_price_to' => null,
            'weight' => $data['weight'],
            'brand' => $brandOptions[$data['brand']] ?? null,
            'manage_stock' => 1,
            'meta_title' => $data['name'],
            'meta_keywords' => 'sữa, '.$data['brand'].', '.$data['age'].', '.$data['package_weight'],
            'meta_description' => $description,
            'milk_age_group' => $ageOptions[$data['age']] ?? null,
            'milk_package_weight' => $data['package_weight'],
            'milk_flavor' => $flavorOptions[$data['flavor']] ?? null,
            'milk_origin' => $originOptions[$data['origin']] ?? null,
            'milk_expiry' => $data['expiry'],
        ];
    }

    protected function saveAttributeValue(int $productId, string $code, mixed $value, string $locale, string $channel): void
    {
        $attribute = DB::table('attributes')->where('code', $code)->first();

        if (! $attribute) {
            return;
        }

        $field = $this->attributeTypeFields[$attribute->type] ?? 'text_value';

        $uniqueId = collect([
            $attribute->value_per_channel ? $channel : null,
            $attribute->value_per_locale ? $locale : null,
            $productId,
            $attribute->id,
        ])->filter()->implode('|');

        $base = [
            'text_value' => null,
            'boolean_value' => null,
            'integer_value' => null,
            'float_value' => null,
            'datetime_value' => null,
            'date_value' => null,
            'json_value' => null,
            'locale' => $attribute->value_per_locale ? $locale : null,
            'channel' => $attribute->value_per_channel ? $channel : null,
            'product_id' => $productId,
            'attribute_id' => $attribute->id,
            'unique_id' => $uniqueId,
        ];

        $base[$field] = $value;

        DB::table('product_attribute_values')->updateOrInsert([
            'unique_id' => $uniqueId,
        ], $base);
    }
}
