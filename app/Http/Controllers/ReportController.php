<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReturn;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from');
        $to = $request->date('to');
        $tab = $request->query('tab', 'pengguna');
        $tabs = ['pengguna', 'kategori', 'buku', 'pinjam', 'pengembalian'];
        $activeTab = in_array($tab, $tabs, true) ? $tab : 'pengguna';

        return view($this->roleView('reports.index'), [
            'from' => $from,
            'to' => $to,
            'activeTab' => $activeTab,
            'books' => Book::count(),
            'users' => User::where('role', 'user')->count(),
            'staff' => User::where('role', 'petugas')->count(),
            'categories' => Category::count(),
            'pending' => Borrowing::where('status', 'menunggu')->count(),
            'borrowings' => Borrowing::when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))->count(),
            'returns' => BookReturn::when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))->count(),
            'userRows' => User::where('role', 'user')->latest()->get(),
            'categoryRows' => Category::withCount('books')->orderBy('name')->get(),
            'bookRows' => Book::with('category')->latest()->get(),
            'borrowingRows' => Borrowing::with(['user', 'book'])
                ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
                ->latest()
                ->get(),
            'returnRows' => BookReturn::with(['borrowing.user', 'borrowing.book'])
                ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
                ->latest()
                ->get(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $from = $request->date('from');
        $to = $request->date('to');
        $fileName = 'laporan-pustakakita-'.now()->format('Ymd-His').'.csv';

        $borrowings = Borrowing::with(['user', 'book'])
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->get();

        $returns = BookReturn::with(['borrowing.user', 'borrowing.book'])
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($borrowings, $returns) {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['Laporan Peminjaman']);
            fputcsv($output, ['User', 'Email', 'Buku', 'Status', 'Tanggal Pinjam', 'Deadline', 'Tanggal Dibuat']);
            foreach ($borrowings as $borrowing) {
                fputcsv($output, [
                    $borrowing->user->name,
                    $borrowing->user->email,
                    $borrowing->book->title,
                    $borrowing->status,
                    optional($borrowing->borrowed_at)->format('Y-m-d') ?: '-',
                    optional($borrowing->deadline_at)->format('Y-m-d') ?: '-',
                    optional($borrowing->created_at)->format('Y-m-d H:i:s') ?: '-',
                ]);
            }

            fputcsv($output, []);
            fputcsv($output, ['Laporan Pengembalian']);
            fputcsv($output, ['User', 'Email', 'Buku', 'Tanggal Kembali', 'Terlambat', 'Denda', 'Catatan']);
            foreach ($returns as $return) {
                fputcsv($output, [
                    $return->borrowing->user->name,
                    $return->borrowing->user->email,
                    $return->borrowing->book->title,
                    optional($return->returned_at)->format('Y-m-d') ?: '-',
                    $return->late_days.' hari',
                    $return->fine,
                    $return->note ?: '-',
                ]);
            }

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    private function roleView(string $view): string
    {
        return auth()->user()?->role.'.'.$view;
    }
}
