<?php

namespace App\Http\Controllers;

use App\Services\JsonDataStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function __construct(private JsonDataStore $store) {}

    public function login() { return view('login'); }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $deposits = $this->store->deposits($user->role === 'admin' ? null : (int) $user->id);
        $thisMonth = $deposits->filter(fn ($item) => $item->date->format('Y-m') === now()->format('Y-m'));
        $summary = [
            ['label' => 'Sampah terkumpul', 'value' => number_format((float) $deposits->sum('weight'), 2, ',', '.') . ' kg', 'icon' => '♻', 'tone' => 'green'],
            ['label' => 'Nasabah aktif', 'value' => $this->store->userCountByRole('user') . ' orang', 'icon' => '♙', 'tone' => 'blue'],
            ['label' => 'Total transaksi', 'value' => $deposits->count(), 'icon' => '▤', 'tone' => 'orange'],
            ['label' => 'Setoran bulan ini', 'value' => $thisMonth->count() . ' transaksi', 'icon' => '★', 'tone' => 'purple'],
        ];
        $activities = $deposits->take(5);
        return view('dashboard', compact('summary', 'activities'));
    }

    public function pengelolaan()
    {
        $user = Auth::user();
        $deposits = $this->store->deposits($user->role === 'admin' ? null : (int) $user->id);
        $totalCount = $deposits->count();
        $totalWeight = number_format((float) $deposits->sum('weight'), 2, ',', '.');
        $facultyCount = $deposits->pluck('faculty')->unique()->count();
        $today = now()->toDateString();
        return view('pengelolaan', compact('deposits', 'totalCount', 'totalWeight', 'facultyCount', 'today'));
    }

    public function storeSetoran(Request $request)
    {
        $validated = $request->validate([
            'faculty' => ['required', 'string', 'max:80'], 'kind' => ['required', 'string', 'max:60'],
            'category' => ['required', 'string', 'max:40'], 'weight' => ['required', 'numeric', 'min:0.01', 'max:100000'],
            'date' => ['required', 'date'],
        ]);
        $validated['user_id'] = (int) Auth::id();
        $validated['weight'] = round((float) $validated['weight'], 2);
        $validated['status'] = 'Diterima';
        $this->store->createDeposit($validated);
        return redirect()->route('pengelolaan')->with('success', 'Setoran berhasil disimpan ke file aplikasi.');
    }

    public function editSetoran(string $id)
    {
        $setoran = $this->store->findDeposit((int) $id);
        abort_if(! $setoran, 404);
        return view('edit-setoran', compact('setoran'));
    }

    public function updateSetoran(Request $request, string $id)
    {
        $setoran = $this->store->findDeposit((int) $id);
        abort_if(! $setoran, 404);
        $validated = $request->validate([
            'faculty' => ['required', 'string', 'max:80'], 'kind' => ['required', 'string', 'max:60'],
            'category' => ['required', 'string', 'max:40'], 'weight' => ['required', 'numeric', 'min:0.01', 'max:100000'],
            'date' => ['required', 'date'], 'status' => ['required', 'in:Diterima,Diproses,Ditolak'],
        ]);
        $validated['weight'] = round((float) $validated['weight'], 2);
        $this->store->updateDeposit((int) $id, $validated);
        return redirect()->route('pengelolaan')->with('success', 'Data setoran berhasil diperbarui.');
    }

    public function deleteSetoran(string $id)
    {
        abort_unless($this->store->deleteDeposit((int) $id), 404);
        return redirect()->route('pengelolaan')->with('success', 'Data setoran berhasil dihapus.');
    }

    public function profile()
    {
        $user = Auth::user();
        $deposits = $this->store->deposits((int) $user->id);
        $profile = [
            'name' => $user->name, 'email' => $user->email, 'role' => ucfirst($user->role),
            'member_id' => 'SAMDA-' . str_pad((string) $user->id, 5, '0', STR_PAD_LEFT),
            'joined' => isset($user->created_at) ? \Illuminate\Support\Carbon::parse($user->created_at)->translatedFormat('F Y') : '-',
            'points' => number_format((float) $deposits->sum('weight') * 10, 0, ',', '.'),
            'deposits' => $deposits->count() . ' kali',
        ];
        return view('profile', compact('profile'));
    }
}
