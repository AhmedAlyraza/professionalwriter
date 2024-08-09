<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('My Orders')]
class MyOrdersPage extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(25);

        // dd($orders);

        return view('livewire.my-orders-page', [
            'orders' => $orders,
        ]);
    }
}