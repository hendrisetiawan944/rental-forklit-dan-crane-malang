<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Service;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:190',
            'message' => 'required|string|max:5000',
        ]);

        Contact::create($data);

        return back()->with('success', 'Terima kasih. Pesan Anda berhasil dikirim.');
    }

    public function storeBooking(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'order_name' => 'required|string|max:120',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'required|string|max:40',
            'days' => 'required|integer|min:1|max:36500',
            'quantity' => 'required|integer|min:1|max:100',
            'start_date' => 'required|date|after_or_equal:today',
            'location' => 'required|string|max:500',
            'coordinates' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:1000',
            'operator' => 'nullable|boolean',
            'delivery_return' => 'nullable|boolean',
        ]);

        $service = Service::where('is_published', true)->findOrFail($data['service_id']);
        if ($service->daily_rate === null) {
            return back()->withErrors(['booking' => 'Pemesanan online belum tersedia untuk unit ini.'])->withInput();
        }

        $days = (int) $data['days'];
        $quantity = (int) $data['quantity'];
        $operator = $request->boolean('operator') && $service->operator_daily_rate !== null;
        $deliveryReturn = $request->boolean('delivery_return') && ($service->delivery_fee !== null || $service->pickup_fee !== null);
        $baseTotal = (float) $service->daily_rate * $days * $quantity;
        $operatorTotal = $operator ? (float) $service->operator_daily_rate * $days * $quantity : 0;
        $deliveryReturnFee = (float) ($service->delivery_fee ?? 0) + (float) ($service->pickup_fee ?? 0);
        $deliveryReturnTotal = $deliveryReturn ? $deliveryReturnFee : 0;
        $grandTotal = $baseTotal + $operatorTotal + $deliveryReturnTotal;
        $coordinates = trim((string) ($data['coordinates'] ?? ''));
        $mapLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($coordinates !== '' ? $coordinates : $data['location']);

        $message = implode("\n", [
            'Nama pesanan/unit: ' . $data['order_name'],
            'Unit: ' . $service->title,
            'Tanggal mulai: ' . $data['start_date'],
            'Jumlah unit: ' . $quantity,
            'Durasi: ' . $days . ' hari',
            'Lokasi pengiriman: ' . $data['location'],
            'Deskripsi tambahan: ' . (trim((string) ($data['description'] ?? '')) ?: 'Tidak ada'),
            'Koordinat: ' . ($coordinates !== '' ? $coordinates : 'Tidak dipilih'),
            'Peta lokasi: ' . $mapLink,
            'Operator: ' . ($operator ? 'Ya (' . $days . ' hari)' : 'Tidak'),
            'Pengiriman/Pengembalian: ' . ($deliveryReturn ? 'Ya' : 'Tidak'),

            '',
            'Rincian estimasi:',
            'Sewa unit: Rp ' . number_format($baseTotal, 0, ',', '.'),
            'Operator: Rp ' . number_format($operatorTotal, 0, ',', '.'),
            'Pengiriman/Pengembalian: Rp ' . number_format($deliveryReturnTotal, 0, ',', '.'),
            'Total estimasi: Rp ' . number_format($grandTotal, 0, ',', '.'),
        ]);

        Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => 'Pemesanan - ' . $data['order_name'],
            'message' => $message,
        ]);

        return back()->with('success', 'Permintaan pemesanan berhasil dikirim. Admin akan menghubungi Anda untuk konfirmasi.');
    }
}
