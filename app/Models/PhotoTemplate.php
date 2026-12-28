<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoTemplate extends Model
{
    public const LAYOUTS = ['satu' => '1 Foto (1080 x 1350)', 'strip' => 'Strip 3 Foto (720 x 1920)', 'kotak' => 'Kotak 4 Foto (1200 x 1600)'];

    protected $table = 'bs_photo_templates';
    protected $fillable = ['name', 'layout', 'bg_color', 'text_color', 'caption', 'frame', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    // Alamat relatif supaya gambar tetap bisa diolah di canvas
    public function frameUrl(): ?string
    {
        return $this->frame ? request()->getBaseUrl() . '/' . $this->frame : null;
    }

    public function toCanvas(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'layout' => $this->layout,
            'bg' => $this->bg_color,
            'text' => $this->text_color,
            'caption' => (string) $this->caption,
            'frame' => $this->frameUrl(),
        ];
    }
}
