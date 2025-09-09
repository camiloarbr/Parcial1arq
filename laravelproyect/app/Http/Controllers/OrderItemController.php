<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;

class OrderItemController extends Controller
{
    public function index(): View
    {
        $viewData = [];
        $viewData['orderItems'] = OrderItem::All();

        return view('orderItem.index')->with('viewData', $viewData);
    }

    public function show(string $id): View
    {
        $viewData = [];
        $orderItem = OrderItem::findOrFail($id);
        $viewData['orderItem'] = $orderItem;

        return view('orderItem.show')->with('viewData', $viewData);
    }

    public function create(): View
    {
        $viewData = [];

        return view('orderItem.create')->with('viewData', $viewData);
    }

    public function save(Request $request): View
    {
        $request->validate([
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unitPrice' => ['required', 'numeric', 'gt:0'],
        ]);

        $orderItem = new OrderItem;
        $orderItem->quantity = $request->input('quantity');
        $orderItem->unitPrice = $request->input('unitPrice');
        $orderItem->save();

        $viewData = [];
        $viewData['orderItem'] = OrderItem::All();
        $viewData['success'] = 'OrderItem created successfully!';

        return view('orderItem.index')->with('viewData', $viewData);
    }

    public function destroy(string $id): View
    {
        $orderItem = OrderItem::findOrFail($id);
        $orderItem->delete();

        $viewData = [];
        $viewData['success'] = 'OrderItem deleted successfully!';

        return view('orederItem.index')->with('viewData', $viewData);
    }
}
