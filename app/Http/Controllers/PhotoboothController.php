<?php

namespace App\Http\Controllers;

use App\Models\BoothPhoto;
use App\Models\Customer;
use App\Models\PhotoTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PhotoboothController extends Controller
{
    public function index()
    {
        return view('photobooth', [
            'templates' => PhotoTemplate::where('is_active', true)->orderBy('id')->get()->map->toCanvas(),
        ]);
    }

    public function admin()
    {
        return view('admin.photobooth', [
            'templates' => PhotoTemplate::orderBy('id')->get(),
            'results' => BoothPhoto::latest('id')->paginate(12),
        ]);
    }

    // Hanya dipanggil kalau pembeli menekan "Kirim ke Admin"
    public function send(Request $request)
    {
        $request->validate(['photo' => 'required|image|mimes:jpg,jpeg,png|max:4096', 'name' => 'nullable|string|max:50']);

        BoothPhoto::create([
            'name' => Customer::find(session('customer_id'))?->name ?? $request->input('name'),
            'photo' => $request->file('photo')->store('booth', 'local'),
        ]);

        return response()->json(['ok' => true]);
    }

    public function photo(BoothPhoto $photo)
    {
        return Storage::disk('local')->response($photo->photo);
    }

    public function destroyPhoto(BoothPhoto $photo)
    {
        Storage::disk('local')->delete($photo->photo);
        $photo->delete();

        return back()->with('success', 'Foto dihapus.');
    }

    public function store(Request $request)
    {
        PhotoTemplate::create($this->data($request));

        return back()->with('success', 'Template ditambahkan.');
    }

    public function update(Request $request, PhotoTemplate $template)
    {
        $data = $this->data($request);

        if ($request->boolean('remove_frame') && ! isset($data['frame'])) {
            $data['frame'] = null;
        }

        if (array_key_exists('frame', $data)) {
            $this->deleteFrame($template);
        }

        $template->update($data);

        return back()->with('success', 'Template diperbarui.');
    }

    public function toggle(PhotoTemplate $template)
    {
        $template->update(['is_active' => ! $template->is_active]);

        return back()->with('success', $template->is_active ? 'Template ditampilkan.' : 'Template disembunyikan.');
    }

    public function destroy(PhotoTemplate $template)
    {
        $this->deleteFrame($template);
        $template->delete();

        return back()->with('success', 'Template dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'layout' => ['required', Rule::in(array_keys(PhotoTemplate::LAYOUTS))],
            'bg_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'caption' => 'nullable|string|max:40',
            'frame' => 'nullable|image|mimes:png,webp|max:4096',
        ], ['frame.mimes' => 'Bingkai harus PNG atau WEBP (bagian foto dibuat transparan).']);

        unset($data['frame']);

        if ($file = $request->file('frame')) {
            $filename = 'frame-' . Str::random(20) . '.' . $file->extension();
            $file->move(public_path('uploads'), $filename);
            $data['frame'] = 'uploads/' . $filename;
        }

        return $data;
    }

    private function deleteFrame(PhotoTemplate $template): void
    {
        if ($template->frame && is_file(public_path($template->frame))) {
            unlink(public_path($template->frame));
        }
    }
}
