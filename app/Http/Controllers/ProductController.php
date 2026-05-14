<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private $filePath = 'products.json';
    
    public function index()
    {
        return view('products.index');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);
        
        $products = $this->getProducts();
        
        $product = [
            'id' => uniqid(),
            'product_name' => $validated['product_name'],
            'quantity' => (int)$validated['quantity'],
            'price' => (float)$validated['price'],
            'datetime_submitted' => now()->toDateTimeString(),
            'total_value' => (int)$validated['quantity'] * (float)$validated['price']
        ];
        
        $products[] = $product;
        $this->saveProducts($products);
        
        return response()->json(['success' => true, 'product' => $product]);
    }
    
    public function getAll()
    {
        $products = $this->getProducts();
        usort($products, function($a, $b) {
            return strtotime($b['datetime_submitted']) - strtotime($a['datetime_submitted']);
        });
        
        $totalSum = array_sum(array_column($products, 'total_value'));
        
        return response()->json([
            'products' => $products,
            'total_sum' => $totalSum
        ]);
    }

    private function getProducts()
    {
        if (Storage::exists($this->filePath)) {
            $content = Storage::get($this->filePath);
            return json_decode($content, true) ?: [];
        }
        return [];
    }
    
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);
        
        $products = $this->getProducts();
        
        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['product_name'] = $validated['product_name'];
                $product['quantity'] = (int)$validated['quantity'];
                $product['price'] = (float)$validated['price'];
                $product['total_value'] = (int)$validated['quantity'] * (float)$validated['price'];
                break;
            }
        }
        
        $this->saveProducts($products);
        
        return response()->json(['success' => true]);
    }
    
    private function saveProducts($products)
    {
        Storage::put($this->filePath, json_encode($products, JSON_PRETTY_PRINT));
    }
}
