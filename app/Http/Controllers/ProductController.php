<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $products = $this->productService->getAllProducts();
            return DataTables::of($products)
                ->addIndexColumn()
                ->addColumn('image', function($row){
                    $url = $row->image ? asset('storage/' . $row->image) : asset('images/no-image.png');
                    return '<img src="'.$url.'" border="0" width="50" class="img-rounded" align="center" />';
                })
                ->addColumn('action', function($row){
                    $btn = '<div class="flex gap-2">';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="editProduct px-2.5 py-1.5 bg-blue-50 text-[#4680ff] rounded-lg font-bold text-xs hover:bg-[#4680ff] hover:text-white transition-all">Edit</a>';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="deleteProduct px-2.5 py-1.5 bg-red-50 text-red-600 rounded-lg font-bold text-xs hover:bg-red-500 hover:text-white transition-all">Delete</a>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }

        return view('products.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $this->productService->storeProduct($request->all());

        return response()->json(['success' => 'Product saved successfully.']);
    }

    public function edit($id)
    {
        $product = Product::find($id);
        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::find($id);
        $this->productService->updateProduct($product, $request->all());

        return response()->json(['success' => 'Product updated successfully.']);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $this->productService->deleteProduct($product);

        return response()->json(['success' => 'Product deleted successfully.']);
    }
}
