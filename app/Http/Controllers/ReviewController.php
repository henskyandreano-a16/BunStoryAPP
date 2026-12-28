<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function index()
    {
        $customer = Customer::find(session('customer_id'));

        return view('reviews', [
            'customer' => $customer,
            'reviews' => Review::visible()->with('customer')->latest()->paginate(10),
            'average' => round((float) Review::visible()->avg('rating'), 1),
            'private' => $customer ? $customer->reviews()->where('type', '!=', 'ulasan')->latest()->get() : collect(),
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:50', 'unique:bs_customers,name', 'not_regex:/admin|bun\s*story/i'],
            'password' => 'required|string|min:6|max:72|confirmed',
        ] + $this->questionRules(), [
            'name.unique' => 'Nama sudah dipakai, pilih nama lain.',
            'name.not_regex' => 'Nama itu tidak boleh dipakai.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Ulangi password tidak sama.',
        ]);

        $data['security_answer'] = Hash::make(Customer::normalize($data['security_answer']));

        return $this->signIn($request, Customer::create($data));
    }

    public function login(Request $request)
    {
        $data = $request->validate(['name' => 'required|string', 'password' => 'required|string']);
        $customer = Customer::where('name', $data['name'])->first();

        if (! $customer || ! Hash::check($data['password'], $customer->password)) {
            throw ValidationException::withMessages(['name' => 'Nama atau password salah.']);
        }

        return $this->signIn($request, $customer);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'password' => 'required|string|min:6|max:72|confirmed',
        ] + $this->questionRules(), ['password.confirmed' => 'Ulangi password tidak sama.']);

        $customer = Customer::where('name', $data['name'])->first();

        if (! $customer
            || $customer->security_question !== $data['security_question']
            || ! Hash::check(Customer::normalize($data['security_answer']), (string) $customer->security_answer)) {
            throw ValidationException::withMessages(['name' => 'Data tidak cocok. Hubungi WhatsApp admin untuk bantuan.']);
        }

        $customer->update(['password' => $data['password']]);

        return $this->signIn($request, $customer);
    }

    public function saveQuestion(Request $request)
    {
        $customer = Customer::find(session('customer_id'));
        abort_unless($customer, 403);

        $data = $request->validate(['current_password' => 'required|string'] + $this->questionRules());

        if (! Hash::check($data['current_password'], $customer->password)) {
            throw ValidationException::withMessages(['current_password' => 'Password salah.']);
        }

        $customer->update([
            'security_question' => $data['security_question'],
            'security_answer' => Hash::make(Customer::normalize($data['security_answer'])),
        ]);

        return back()->with('success', 'Pertanyaan keamanan disimpan.');
    }

    private function questionRules(): array
    {
        return [
            'security_question' => ['required', Rule::in(array_keys(Customer::QUESTIONS))],
            'security_answer' => 'required|string|min:2|max:100',
        ];
    }

    public function logout(Request $request)
    {
        $request->session()->forget('customer_id');

        return redirect()->route('reviews');
    }

    public function store(Request $request)
    {
        $customer = Customer::find(session('customer_id'));
        abort_unless($customer, 403);

        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Review::TYPES))],
            'rating' => 'required_if:type,ulasan|nullable|integer|between:1,5',
            'body' => 'required|string|max:1000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'rating.required_if' => 'Pilih jumlah bintang untuk ulasan.',
            'photo.image' => 'File harus berupa foto.',
            'photo.mimes' => 'Foto harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
            'photo.uploaded' => 'Foto gagal diunggah, coba foto yang lebih kecil.',
        ]);

        if ($data['type'] !== 'ulasan') {
            $data['rating'] = null;
        }

        // Disimpan di folder privat, ditampilkan lewat photo()
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('reviews', 'local');
        }

        $customer->reviews()->create($data);

        return back()->with('success', 'Terima kasih, sudah terkirim!');
    }

    // Foto ulasan umum boleh dilihat siapa saja; sisanya hanya admin dan pemiliknya
    public function photo(Review $review)
    {
        $allowed = session('is_admin')
            || ($review->type === 'ulasan' && ! $review->is_hidden)
            || (int) session('customer_id') === (int) $review->customer_id;

        abort_unless($allowed && $review->photo, 404);

        return Storage::disk('local')->response($review->photo);
    }

    private function signIn(Request $request, Customer $customer)
    {
        $request->session()->regenerate();
        $request->session()->put('customer_id', $customer->id);

        return redirect()->route('reviews')->with('success', "Halo, {$customer->name}!");
    }
}
