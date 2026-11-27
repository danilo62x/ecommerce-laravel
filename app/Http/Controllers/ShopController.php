<?php

namespace App\Http\Controllers;

use App\Support\ShopData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        $products = ShopData::products();

        return view('pages.home', [
            'pageTitle' => null,
            'featured' => array_slice(array_values(array_filter($products, fn ($p) => $p['featured'])), 0, 8),
            'bestsellers' => array_slice(array_values(array_filter($products, fn ($p) => $p['bestseller'])), 0, 4),
            'heroProducts' => array_slice($products, 0, 4),
        ]);
    }

    public function catalog(Request $request): View
    {
        return view('pages.catalog', [
            'pageTitle' => 'Produtos',
            'initialSort' => $request->query('sort', 'relevance'),
        ]);
    }

    public function category(string $slug): View
    {
        $category = ShopData::findCategory($slug);
        abort_if($category === null, 404);

        return view('pages.category', [
            'pageTitle' => $category['name'],
            'category' => $category,
        ]);
    }

    public function search(Request $request): View
    {
        return view('pages.search', [
            'pageTitle' => 'Busca',
            'query' => (string) $request->query('q', ''),
        ]);
    }

    public function product(string $slug): View
    {
        $product = ShopData::findProduct($slug);
        abort_if($product === null, 404);

        return view('pages.product', [
            'pageTitle' => $product['name'],
            'product' => $product,
            'images' => ShopData::productImages($product['slug'], 4),
            'related' => ShopData::related($product),
        ]);
    }

    public function cart(): View
    {
        return view('pages.cart', ['pageTitle' => 'Carrinho']);
    }

    public function checkout(): View
    {
        return view('pages.checkout', ['pageTitle' => 'Finalizar compra']);
    }

    public function orderConfirmed(): View
    {
        return view('pages.order-confirmed', ['pageTitle' => 'Pedido confirmado']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }

    // ─── Account (auth-gated) ───────────────────────────────────
    public function accountOverview(): View
    {
        return view('pages.account.overview', ['pageTitle' => 'Minha conta', 'accountTab' => 'overview']);
    }

    public function accountOrders(): View
    {
        return view('pages.account.orders', ['pageTitle' => 'Pedidos', 'accountTab' => 'orders']);
    }

    public function accountAddresses(): View
    {
        return view('pages.account.addresses', ['pageTitle' => 'Endereços', 'accountTab' => 'addresses']);
    }

    public function accountWishlist(): View
    {
        return view('pages.account.wishlist', ['pageTitle' => 'Favoritos', 'accountTab' => 'wishlist']);
    }
}
