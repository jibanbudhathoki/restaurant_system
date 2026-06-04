<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class Pos extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static string $view = 'filament.pages.pos';
    protected static ?string $title = 'Point of Sale';

    public static function canAccess(): bool
    {
        return auth()->user()->isManager() || auth()->user()->isWaiter();
    }

    public $categories;
    public $activeCategoryId;
    public $items = []; // Cart items
    public $selectedTableId;
    public $search = '';

    public function mount()
    {
        $this->categories = Category::all();
        $this->activeCategoryId = $this->categories->first()?->id;
    }

    public function setCategory($id)
    {
        $this->activeCategoryId = $id;
    }

    public function addToCart($itemId)
    {
        $item = MenuItem::find($itemId);
        
        if (isset($this->items[$itemId])) {
            $this->items[$itemId]['quantity']++;
        } else {
            $this->items[$itemId] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'quantity' => 1,
            ];
        }
    }

    public function removeFromCart($itemId)
    {
        unset($this->items[$itemId]);
    }

    public function updateQuantity($itemId, $quantity)
    {
        if ($quantity <= 0) {
            $this->removeFromCart($itemId);
            return;
        }
        $this->items[$itemId]['quantity'] = $quantity;
    }

    public function getTotalProperty()
    {
        return collect($this->items)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function placeOrder()
    {
        if (empty($this->items)) {
            Notification::make()->title('Cart is empty')->danger()->send();
            return;
        }

        if (!$this->selectedTableId) {
            Notification::make()->title('Please select a table')->danger()->send();
            return;
        }

        $order = Order::create([
            'table_id' => $this->selectedTableId,
            'status' => 'pending',
            'total_price' => $this->total,
        ]);

        foreach ($this->items as $item) {
            $order->orderItems()->create([
                'menu_item_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Mark table as occupied
        Table::find($this->selectedTableId)->update(['status' => 'occupied']);

        $this->items = [];
        $this->selectedTableId = null;

        Notification::make()
            ->title('Order placed successfully')
            ->success()
            ->actions([
                \Filament\Notifications\Actions\Action::make('view_invoice')
                    ->label('Print Invoice')
                    ->url(route('orders.invoice', $order))
                    ->openUrlInNewTab(),
            ])
            ->send();
    }

    protected function getViewData(): array
    {
        return [
            'menuItems' => MenuItem::where('category_id', $this->activeCategoryId)
                ->where('name', 'like', "%{$this->search}%")
                ->get(),
            'tables' => Table::where('status', 'available')->get(),
        ];
    }
}
