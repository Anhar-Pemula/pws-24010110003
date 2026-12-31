<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class CityController extends Controller
{
    /**
     * Daftar kota/kabupaten.
     *
     * Mengambil daftar kota/kabupaten terpaginasi. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    /**
     * Daftar kota/kabupaten berdasarkan provinsi.
     *
     * Mengambil kota/kabupaten milik provinsi tertentu. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function indexByProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }

    /**
     * Tambah kota/kabupaten baru.
     *
     * Menyimpan data kota/kabupaten baru. Hanya admin dan operator (Bearer token).
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Detail kota/kabupaten.
     *
     * Menampilkan detail satu kota/kabupaten beserta provinsinya. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    /**
     * Perbarui kota/kabupaten.
     *
     * Mengubah data kota/kabupaten yang ada. Hanya admin dan operator (Bearer token).
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Hapus kota/kabupaten.
     *
     * Menghapus kota/kabupaten (soft delete). Hanya admin dan operator (Bearer token).
     */
    #[Response(409, description: 'Kota/kabupaten masih memiliki kecamatan.')]
    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan kota/kabupaten.
     *
     * Memulihkan kota/kabupaten yang terhapus (soft delete). Hanya admin (Bearer token).
     */
    #[Response(404, description: 'Data kota/kabupaten yang dihapus tidak ditemukan.')]
    #[Response(409, description: 'Provinsi induk masih terhapus.')]
    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        $provinceDeleted = Province::withTrashed()
            ->whereKey($city->province_id)
            ->whereNotNull('deleted_at')
            ->exists();

        abort_if($provinceDeleted, 409, 'Province is deleted.');

        $city->restore();

        return new CityResource($city->fresh());
    }
}