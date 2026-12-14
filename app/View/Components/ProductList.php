<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Product;
use Illuminate\Support\Facades\DB;


class ProductList extends Component
{
    /**
     * Create a new component instance.
     */
    public $products;
    public function __construct(public string $title, public string $promo )
    {

        $this->products = DB::table('products')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {


        return view('components.shop.product-list');
    }
}
