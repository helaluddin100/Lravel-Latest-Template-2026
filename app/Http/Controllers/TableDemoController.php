<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TableDemoController extends Controller
{
    /**
     * @return array<int, array<string, mixed>>
     */
    private function demoProducts(): array
    {
        return [
            ['id' => 1, 'sku' => 'SKU-001', 'name' => 'Silver chain 18"', 'cat' => 'Necklace', 'price_fmt' => '৳2,400', 'stock' => 24, 'status' => 'active'],
            ['id' => 2, 'sku' => 'SKU-014', 'name' => 'Gold ring 22k', 'cat' => 'Ring', 'price_fmt' => '৳8,900', 'stock' => 3, 'status' => 'active'],
            ['id' => 3, 'sku' => 'SKU-022', 'name' => 'Pearl studs', 'cat' => 'Earrings', 'price_fmt' => '৳1,150', 'stock' => 0, 'status' => 'out'],
            ['id' => 4, 'sku' => 'SKU-031', 'name' => 'Bracelet cuff', 'cat' => 'Bracelet', 'price_fmt' => '৳3,200', 'stock' => 11, 'status' => 'active'],
            ['id' => 5, 'sku' => 'SKU-044', 'name' => 'Pendant lotus', 'cat' => 'Pendant', 'price_fmt' => '৳950', 'stock' => 48, 'status' => 'active'],
            ['id' => 6, 'sku' => 'SKU-051', 'name' => 'Diamond studs 0.5ct', 'cat' => 'Earrings', 'price_fmt' => '৳45,000', 'stock' => 4, 'status' => 'active'],
            ['id' => 7, 'sku' => 'SKU-062', 'name' => 'Rose gold bangle', 'cat' => 'Bracelet', 'price_fmt' => '৳12,400', 'stock' => 7, 'status' => 'draft'],
            ['id' => 8, 'sku' => 'SKU-073', 'name' => 'Platinum band', 'cat' => 'Ring', 'price_fmt' => '৳22,000', 'stock' => 2, 'status' => 'active'],
            ['id' => 9, 'sku' => 'SKU-084', 'name' => 'Charm bracelet starter', 'cat' => 'Bracelet', 'price_fmt' => '৳4,100', 'stock' => 0, 'status' => 'out'],
            ['id' => 10, 'sku' => 'SKU-095', 'name' => 'Heritage necklace', 'cat' => 'Necklace', 'price_fmt' => '৳18,750', 'stock' => 1, 'status' => 'active'],
            ['id' => 11, 'sku' => 'SKU-106', 'name' => 'Signet ring custom', 'cat' => 'Ring', 'price_fmt' => '৳9,200', 'stock' => 5, 'status' => 'draft'],
            ['id' => 12, 'sku' => 'SKU-117', 'name' => 'Anklet silver', 'cat' => 'Bracelet', 'price_fmt' => '৳1,800', 'stock' => 33, 'status' => 'active'],
            ['id' => 13, 'sku' => 'SKU-128', 'name' => 'Opal pendant', 'cat' => 'Pendant', 'price_fmt' => '৳6,300', 'stock' => 8, 'status' => 'active'],
            ['id' => 14, 'sku' => 'SKU-139', 'name' => 'Kids lockets', 'cat' => 'Pendant', 'price_fmt' => '৳2,100', 'stock' => 15, 'status' => 'active'],
            ['id' => 15, 'sku' => 'SKU-140', 'name' => 'Watch strap gold', 'cat' => 'Accessory', 'price_fmt' => '৳3,400', 'stock' => 0, 'status' => 'out'],
        ];
    }

    public function __invoke(Request $request): View
    {
        $products = Collection::make($this->demoProducts());

        $q = $request->string('q')->trim()->value();
        if ($q !== '') {
            $needle = mb_strtolower($q);
            $products = $products->filter(function (array $p) use ($needle) {
                return str_contains(mb_strtolower($p['name']), $needle)
                    || str_contains(mb_strtolower($p['sku']), $needle);
            });
        }

        $category = $request->string('category')->value();
        if ($category !== '') {
            $products = $products->where('cat', $category);
        }

        $status = $request->string('status')->value();
        if ($status !== '' && $status !== 'all') {
            $products = $products->where('status', $status);
        }

        $products = $products->values();

        $perPage = min(max((int) $request->input('per_page', 5), 3), 25);
        $currentPage = max((int) $request->input('page', 1), 1);

        $paginator = new LengthAwarePaginator(
            $products->forPage($currentPage, $perPage)->values()->all(),
            $products->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ]
        );

        $paginator->withQueryString();

        $categories = Collection::make($this->demoProducts())
            ->pluck('cat')
            ->unique()
            ->sort()
            ->values();

        return view('ui.table-demo', [
            'products' => $paginator,
            'categories' => $categories,
            'filters' => [
                'q' => $q,
                'category' => $category,
                'status' => $status === '' ? 'all' : $status,
                'per_page' => $perPage,
            ],
        ]);
    }
}
