<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Dedoc\Scramble\Attributes\Response;

class ProvinceController extends Controller
{
    /**
     * Daftar provinsi.
     *
     * Mengambil daftar provinsi terpaginasi. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    public function index()
    {
        return ProvinceResource::collection(Province::orderBy('id')->paginate(10));
    }

    /**
     * Tambah provinsi baru.
     *
     * Menyimpan data provinsi baru. Hanya admin dan operator (Bearer token).
     */
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());
        return new ProvinceResource($province);
    }

    /**
     * Detail provinsi.
     *
     * Menampilkan detail satu provinsi. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    /**
     * Perbarui provinsi.
     *
     * Mengubah data provinsi yang ada. Hanya admin dan operator (Bearer token).
     */
    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());
        return new ProvinceResource($province);
    }

    /**
     * Hapus provinsi.
     *
     * Menghapus provinsi. Hanya admin dan operator (Bearer token).
     */
    #[Response(409, description: 'Provinsi masih memiliki kota/kabupaten.')]
    public function destroy(Province $province)
    {
        abort_if($province->cities()->exists(), 409, 'Province still has cities.');

        $province->delete();
        return response()->noContent();
    }
}