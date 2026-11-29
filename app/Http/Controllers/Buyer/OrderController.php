<?php

namespace App\Http\Controllers\Buyer;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use App\Services\PaymentStatusSyncService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderStatusService $orderStatusService,
        protected PaymentStatusSyncService $syncService
    ) {}

    public function index(Request $request)
    {
        $status = $request->input('status');

        $orders = Order::where('user_id', $request->user()->id)
            ->when(! empty($status) && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with(['items.product', 'payment'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Auto-sync pending DOKU orders when buyer returns to Orders page
        if (! empty(config('doku.client_id')) && ! app()->runningUnitTests()) {
            foreach ($orders as $order) {
                $this->autoSyncIfPendingDoku($order);
            }
        }

        if ($request->wantsJson()) {
            return response()->json($orders);
        }

        if (view()->exists('buyer.orders.index')) {
            return view('buyer.orders.index', compact('orders'));
        }

        return response()->json($orders);
    }

    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $order->loadMissing(['items.product', 'payment', 'user']);

        // Auto-sync immediately when buyer returns from DOKU Checkout / Simulator
        if (! empty(config('doku.client_id')) && ! app()->runningUnitTests()) {
            $this->autoSyncIfPendingDoku($order);
        }

        if ($request->wantsJson()) {
            return response()->json($order);
        }

        if (view()->exists('buyer.orders.show')) {
            return view('buyer.orders.show', compact('order'));
        }

        return response()->json($order);
    }

    protected function autoSyncIfPendingDoku(Order $order): void
    {
        $payment = $order->payment;

        if (
            $order->status === OrderStatus::PENDING_PAYMENT
            && $payment
            && $payment->provider !== 'midtrans_sandbox'
            && $payment->status === PaymentStatus::PENDING
        ) {
            try {
                $this->syncService->syncPaymentStatus($order);
                $order->refresh();
                $order->load(['items.product', 'payment']);
            } catch (\Throwable) {
                // Keep page rendering smoothly even if gateway is temporarily unreachable
            }
        }
    }

    public function cancel(Request $request, Order $order)
    {
        $this->authorize('cancel', $order);

        $this->orderStatusService->cancelOrder($order, 'Dibatalkan oleh Pembeli');

        return redirect()->route('buyer.orders.show', $order)->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function confirmReceipt(Request $request, Order $order)
    {
        $this->authorize('complete', $order);

        $this->orderStatusService->markAsCompleted($order);

        return redirect()->route('buyer.orders.show', $order)->with('success', 'Pesanan telah selesai. Terima kasih!');
    }
}
