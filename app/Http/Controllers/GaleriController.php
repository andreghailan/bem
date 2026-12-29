<?php

namespace App\Http\Controllers;

use App\Http\Requests\GaleriRequest;
use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        $items = Galeri::query()->orderBy('urutan')->latest('tanggal_kegiatan')->paginate(20);
        return view('dashboard.bem.galeri.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.galeri.create');
    }

    public function store(GaleriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['foto'] = $this->storeCompressedPhoto($request->file('foto'));

        Galeri::create($data);

        return redirect()->route('dashboard.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('dashboard.bem.galeri.edit', ['item' => $galeri]);
    }

    public function update(GaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->storeCompressedPhoto($request->file('foto'));
        }

        $oldPhoto = $galeri->foto;
        $galeri->update($data);
        if (isset($data['foto']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('dashboard.galeri.index')->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }
        $galeri->delete();

        return redirect()->route('dashboard.galeri.index')->with('success', 'Data galeri berhasil dihapus.');
    }

    private function storeCompressedPhoto(UploadedFile $file): string
    {
        if (!extension_loaded('gd')) {
            throw ValidationException::withMessages([
                'foto' => 'Pemrosesan foto tidak tersedia. Aktifkan ekstensi GD pada PHP XAMPP.',
            ]);
        }

        $sourcePath = $file->getRealPath();
        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false) {
            throw ValidationException::withMessages([
                'foto' => 'Foto tidak dapat dibaca. Silakan pilih file gambar yang valid.',
            ]);
        }

        $imageType = $imageInfo[2] ?? null;
        $source = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp')
                ? @imagecreatefromwebp($sourcePath)
                : false,
            default => false,
        };

        if ($source === false) {
            throw ValidationException::withMessages([
                'foto' => 'Format foto tidak dapat diproses oleh GD. Gunakan JPG, PNG, atau WebP yang didukung PHP.',
            ]);
        }

        $destination = null;

        try {
            if ($imageType === IMAGETYPE_JPEG) {
                if (!function_exists('exif_read_data')) {
                    throw ValidationException::withMessages([
                        'foto' => 'Orientasi foto HP tidak dapat dibaca. Aktifkan ekstensi EXIF pada PHP XAMPP.',
                    ]);
                }

                $exif = @exif_read_data($sourcePath);
                $orientation = is_array($exif)
                    ? (int) ($exif['Orientation'] ?? $exif['IFD0']['Orientation'] ?? 1)
                    : 1;

                $this->applyExifOrientation($source, $orientation);
            }

            $originalWidth = imagesx($source);
            $originalHeight = imagesy($source);
            $scale = min(1, 1600 / $originalWidth);
            $targetWidth = max(1, (int) round($originalWidth * $scale));
            $targetHeight = max(1, (int) round($originalHeight * $scale));

            $destination = imagecreatetruecolor($targetWidth, $targetHeight);
            if ($destination === false) {
                throw ValidationException::withMessages([
                    'foto' => 'Foto gagal diproses. Silakan coba gambar dengan ukuran lebih kecil.',
                ]);
            }

            $white = imagecolorallocate($destination, 255, 255, 255);
            if ($white === false || !imagefill($destination, 0, 0, $white)
                || !imagecopyresampled($destination, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $originalWidth, $originalHeight)) {
                throw ValidationException::withMessages([
                    'foto' => 'Foto gagal dikompres. Silakan coba unggah gambar lain.',
                ]);
            }

            if (!ob_start()) {
                throw ValidationException::withMessages([
                    'foto' => 'Foto gagal dikompres. Silakan coba lagi.',
                ]);
            }

            try {
                $encoded = imagejpeg($destination, null, 80);
                $jpeg = ob_get_contents();
            } finally {
                ob_end_clean();
            }

            if (!$encoded || !is_string($jpeg) || $jpeg === '') {
                throw ValidationException::withMessages([
                    'foto' => 'Foto gagal dikompres menjadi JPEG. Silakan coba unggah gambar lain.',
                ]);
            }

            $storedPath = 'bem/galeri/' . Str::uuid() . '.jpg';
            if (!Storage::disk('public')->put($storedPath, $jpeg)) {
                throw ValidationException::withMessages([
                    'foto' => 'Foto hasil kompresi gagal disimpan. Silakan coba lagi.',
                ]);
            }

            return $storedPath;
        } finally {
            if ($destination instanceof \GdImage) {
                imagedestroy($destination);
            }
            if ($source instanceof \GdImage) {
                imagedestroy($source);
            }
        }
    }

    private function applyExifOrientation(&$image, int $orientation): void
    {
        $flip = null;

        switch ($orientation) {
            case 2:
                $flip = IMG_FLIP_HORIZONTAL;
                break;
            case 3:
                $this->rotateImage($image, 180);
                break;
            case 4:
                $flip = IMG_FLIP_VERTICAL;
                break;
            case 5:
                $this->rotateImage($image, -90);
                $flip = IMG_FLIP_HORIZONTAL;
                break;
            case 6:
                $this->rotateImage($image, -90);
                break;
            case 7:
                $this->rotateImage($image, -90);
                $flip = IMG_FLIP_VERTICAL;
                break;
            case 8:
                $this->rotateImage($image, 90);
                break;
        }

        if ($flip !== null && !imageflip($image, $flip)) {
            throw ValidationException::withMessages([
                'foto' => 'Orientasi foto tidak dapat diperbaiki. Silakan coba unggah gambar lain.',
            ]);
        }
    }

    private function rotateImage(&$image, int $angle): void
    {
        $white = imagecolorallocate($image, 255, 255, 255);
        $rotated = $white === false ? false : @imagerotate($image, $angle, $white);

        if ($rotated === false) {
            throw ValidationException::withMessages([
                'foto' => 'Orientasi foto tidak dapat diperbaiki. Silakan coba unggah gambar lain.',
            ]);
        }

        imagedestroy($image);
        $image = $rotated;
    }
}
