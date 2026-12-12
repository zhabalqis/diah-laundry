<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $r)
    {
        $periodes = Order::get(['tanggal'])->map(fn ($o) => $o->tanggal->format('Y-m'))->unique()->sortDesc()->values();
        $periode = $r->query('periode', $periodes->first() ?? 'semua');

        $q = Order::with('paket')->orderBy('tanggal')->orderBy('id');
        if ($periode !== 'semua' && preg_match('/^(\d{4})-(\d{2})$/', $periode, $m)) {
            $q->whereYear('tanggal', $m[1])->whereMonth('tanggal', $m[2]);
        }
        $orders = $q->get();
        $sukses = $orders->where('status', 'Sukses');

        return view('laporan', [
            'orders' => $orders, 'periodes' => $periodes, 'periode' => $periode,
            'pendapatan' => $sukses->sum('total'),
            'diskon' => (int) $sukses->sum('diskon_nominal'),
            'pending' => $orders->where('status', 'Pending')->count(),
            'rekap' => $sukses->groupBy(fn ($o) => $o->paket->nama)->map(fn ($g) => ['n' => $g->count(), 'total' => $g->sum('total')]),
        ]);
    }
}
