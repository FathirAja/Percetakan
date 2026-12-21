<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([$field => $data['login'], 'password' => $data['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['login' => 'Email/WhatsApp atau password salah.'])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Wajib dicentang sebelum mendaftar.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function mockPayment(string $orderCode)
    {
        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();

        return view('store.payment-mock', compact('order'));
    }

    public function confirmMockPayment(string $orderCode)
    {
        // ponytail: local payment simulator; replace with Midtrans Snap token + webhook handler
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        $order->update([
            'payment_status' => 'paid',
            'status' => $order->status === 'menunggu_pembayaran' ? 'menunggu_cek_file' : $order->status,
        ]);

        return redirect()->route('track', ['kode' => $order->order_code])
            ->with('paid_success', 'Pembayaran berhasil dikonfirmasi! Tim kami sedang memeriksa file desain Anda.');
    }

    public function invoice(string $orderCode)
    {
        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();

        return view('store.invoice', compact('order'));
    }
}
