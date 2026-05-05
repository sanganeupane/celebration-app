<?php

namespace App\Http\Controllers;

use App\Models\OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderReuquestController extends Controller
{
    /**
     * Display a listing of all celebration orders (excludes soft deleted)
     */
    public function index()
    {
        $orders = OrderRequest::whereNull('deleted_at')->orderBy('created_at', 'desc')->paginate(15);
        $totalOrders = OrderRequest::whereNull('deleted_at')->count();
        $pendingOrders = OrderRequest::whereNull('deleted_at')->pending()->count();
        $completedOrders = OrderRequest::whereNull('deleted_at')->completed()->count();
        $totalAmount = OrderRequest::whereNull('deleted_at')->sum('amount');
        $trashedCount = OrderRequest::onlyTrashed()->count();

        return view('order.index', compact('orders', 'totalOrders', 'pendingOrders', 'completedOrders', 'totalAmount', 'trashedCount'));
    }

    /**
     * Show the form for creating a new order
     */
    public function create()
    {
        return view('order.create');
    }

    /**
     * Store a newly created order in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:order_requests,email',
            'phone' => 'nullable|string|max:20',
            'celebration_type' => 'required|in:birthday,anniversary,wedding,engagement,graduation,promotion,baby_shower,retirement,other',
            'celebration_date' => 'required|date|after_or_equal:today',
            'celebration_description' => 'nullable|string|max:1000',
            'payment_type' => 'required|in:credit_card,debit_card,upi,netbanking,wallet,bank_transfer',
            'amount' => 'required|numeric|min:0.01',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle QR Code image upload
        if ($request->hasFile('qr_image')) {
            $qrPath = $request->file('qr_image')->store('order_qr_codes', 'public');
            $validated['qr_image'] = $qrPath;
        }

        // Handle Payment Screenshot upload
        if ($request->hasFile('payment_screenshot')) {
            $screenshotPath = $request->file('payment_screenshot')->store('order_payment_screenshots', 'public');
            $validated['payment_screenshot'] = $screenshotPath;
        }

        $order = OrderRequest::create($validated);

        return redirect()->route('order.show', $order->id)
            ->with('success', 'Celebration order created successfully! 💕');
    }

    /**
     * Display the specified order
     */
    public function show(OrderRequest $order)
    {
        return view('order.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order
     */
    public function edit(OrderRequest $order)
    {
        return view('order.edit', compact('order'));
    }

    /**
     * Update the specified order in database
     */
    public function update(Request $request, OrderRequest $order)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:order_requests,email,' . $order->id,
            'phone' => 'nullable|string|max:20',
            'celebration_type' => 'required|in:birthday,anniversary,wedding,engagement,graduation,promotion,baby_shower,retirement,other',
            'celebration_date' => 'required|date',
            'celebration_description' => 'nullable|string|max:1000',
            'payment_type' => 'required|in:credit_card,debit_card,upi,netbanking,wallet,bank_transfer',
            'amount' => 'required|numeric|min:0.01',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle QR Code image update
        if ($request->hasFile('qr_image')) {
            // Delete old image
            if ($order->qr_image && Storage::disk('public')->exists($order->qr_image)) {
                Storage::disk('public')->delete($order->qr_image);
            }
            $qrPath = $request->file('qr_image')->store('order_qr_codes', 'public');
            $validated['qr_image'] = $qrPath;
        }

        // Handle Payment Screenshot update
        if ($request->hasFile('payment_screenshot')) {
            // Delete old image
            if ($order->payment_screenshot && Storage::disk('public')->exists($order->payment_screenshot)) {
                Storage::disk('public')->delete($order->payment_screenshot);
            }
            $screenshotPath = $request->file('payment_screenshot')->store('order_payment_screenshots', 'public');
            $validated['payment_screenshot'] = $screenshotPath;
        }

        $order->update($validated);

        return redirect()->route('order.show', $order->id)
            ->with('success', 'Celebration order updated successfully! ✨');
    }

    /**
     * Delete the specified order (soft delete)
     */
    public function destroy(OrderRequest $order)
    {
        $order->delete();

        return redirect()->route('order.index')
            ->with('success', 'Celebration order moved to trash! 🗑️');
    }

    /**
     * Restore a soft deleted order
     */
    public function restore($id)
    {
        $order = OrderRequest::onlyTrashed()->findOrFail($id);
        $order->restore();

        return redirect()->route('order.index')
            ->with('success', 'Celebration order restored successfully! ✓');
    }

    /**
     * Permanently delete a soft deleted order
     */
    public function forceDelete($id)
    {
        $order = OrderRequest::onlyTrashed()->findOrFail($id);
        
        // Delete associated images
        if ($order->qr_image && Storage::disk('public')->exists($order->qr_image)) {
            Storage::disk('public')->delete($order->qr_image);
        }
        if ($order->payment_screenshot && Storage::disk('public')->exists($order->payment_screenshot)) {
            Storage::disk('public')->delete($order->payment_screenshot);
        }

        $order->forceDelete();

        return redirect()->route('order.trashed')
            ->with('success', 'Celebration order permanently deleted! 🗑️');
    }

    /**
     * Display soft deleted (trashed) orders
     */
    public function trashed()
    {
        $orders = OrderRequest::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(15);
        $trashedCount = OrderRequest::onlyTrashed()->count();

        return view('order.trashed', compact('orders', 'trashedCount'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, OrderRequest $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Order status updated successfully! ✓');
    }

    /**
     * Export orders to CSV
     */
    public function export()
    {
        $orders = OrderRequest::all();
        
        $csvFileName = 'celebration_orders_' . now()->format('Y_m_d_His') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $csvFileName . '"');
        
        $output = fopen('php://output', 'w');
        
        // Add CSV header
        fputcsv($output, [
            'Order ID',
            'Name',
            'Email',
            'Phone',
            'Celebration Type',
            'Celebration Date',
            'Payment Type',
            'Amount',
            'Status',
            'Created At',
            'Updated At'
        ]);
        
        // Add CSV data
        foreach ($orders as $order) {
            fputcsv($output, [
                $order->id,
                $order->name,
                $order->email,
                $order->phone,
                $order->celebration_type,
                $order->celebration_date,
                $order->payment_type,
                $order->amount,
                $order->status,
                $order->created_at,
                $order->updated_at,
            ]);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Show public celebration registration form
     */
    public function publicRegister($type)
    {
        // Validate celebration type
        $validTypes = [
            'birthday' => '🎂 Birthday',
            'anniversary' => '💑 Anniversary',
            'valentine' => '💕 Valentine\'s Day',
            'wedding' => '💍 Wedding',
            'engagement' => '💎 Engagement',
            'graduation' => '🎓 Graduation',
            'promotion' => '🚀 Promotion',
            'baby_shower' => '👶 Baby Shower',
            'retirement' => '🏖️ Retirement',
            'mother_day' => '👩 Mother\'s Day',
            'father_day' => '👨 Father\'s Day',
            'christmas' => '🎄 Christmas',
            'new_year' => '🎆 New Year',
            'other' => '✨ Other',
        ];

        if (!array_key_exists($type, $validTypes)) {
            return redirect('/')->with('error', 'Invalid celebration type! 💔');
        }

        $celebrationLabel = $validTypes[$type];
        
        return view('celebrate.register', compact('type', 'celebrationLabel'));
    }

    /**
     * Store public celebration registration
     */
    public function publicStore(Request $request, $type)
    {
        // Validate celebration type
        $validTypes = ['birthday', 'anniversary', 'valentine', 'wedding', 'engagement', 'graduation', 'promotion', 'baby_shower', 'retirement', 'mother_day', 'father_day', 'christmas', 'new_year', 'other'];

        if (!in_array($type, $validTypes)) {
            return redirect('/')->with('error', 'Invalid celebration type! 💔');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:order_requests,email',
            'phone' => 'nullable|string|max:20',
            'celebration_date' => 'required|date|after_or_equal:today',
            'celebration_description' => 'nullable|string|max:1000',
            'payment_type' => 'required|in:credit_card,debit_card,upi,netbanking,wallet,bank_transfer',
            'amount' => 'required|numeric|min:0.01',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['celebration_type'] = $type;
        $validated['status'] = 'pending';

        // Handle QR Code image upload
        if ($request->hasFile('qr_image')) {
            $qrPath = $request->file('qr_image')->store('order_qr_codes', 'public');
            $validated['qr_image'] = $qrPath;
        }

        // Handle Payment Screenshot upload
        if ($request->hasFile('payment_screenshot')) {
            $screenshotPath = $request->file('payment_screenshot')->store('order_payment_screenshots', 'public');
            $validated['payment_screenshot'] = $screenshotPath;
        }

        $order = OrderRequest::create($validated);

        return redirect()->route('celebrate.thank-you', ['type' => $type, 'order' => $order->id])
            ->with('success', 'Your celebration has been registered! 💕');
    }

    /**
     * Show thank you page
     */
    public function thankYou($type, $order)
    {
        $order = OrderRequest::findOrFail($order);
        
        $validTypes = [
            'birthday' => '🎂 Birthday',
            'anniversary' => '💑 Anniversary',
            'valentine' => '💕 Valentine\'s Day',
            'wedding' => '💍 Wedding',
            'engagement' => '💎 Engagement',
            'graduation' => '🎓 Graduation',
            'promotion' => '🚀 Promotion',
            'baby_shower' => '👶 Baby Shower',
            'retirement' => '🏖️ Retirement',
            'mother_day' => '👩 Mother\'s Day',
            'father_day' => '👨 Father\'s Day',
            'christmas' => '🎄 Christmas',
            'new_year' => '🎆 New Year',
            'other' => '✨ Other',
        ];

        if (!array_key_exists($type, $validTypes)) {
            return redirect('/')->with('error', 'Invalid celebration type! 💔');
        }

        $celebrationLabel = $validTypes[$type];
        
        return view('celebrate.thank-you', compact('type', 'celebrationLabel', 'order'));
    }
}
