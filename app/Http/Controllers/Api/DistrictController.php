<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class DistrictController extends Controller
{
    /**
     * Daftar kecamatan.
     *
     * Mengambil daftar kecamatan terpaginasi. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    /**
     * Daftar kecamatan berdasarkan kota/kabupaten.
     *
     * Mengambil kecamatan milik kota/kabupaten tertentu. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function indexByCity(City $city)
    {
        return DistrictResource::collection($city->districts()->orderBy('code')->paginate(10));
    }

    /**
     * Tambah kecamatan baru.
     *
     * Menyimpan data kecamatan baru. Hanya admin dan operator (Bearer token).
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Detail kecamatan.
     *
     * Menampilkan detail satu kecamatan beserta kota/kabupatennya. Dapat diakses oleh admin, operator, dan user (Bearer token).
     */
    public function show(District $district)
    {
        $district->load('city');

        return new DistrictResource($district);
    }

    /**
     * Perbarui kecamatan.
     *
     * Mengubah data kecamatan yang ada. Hanya admin dan operator (Bearer token).
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Hapus kecamatan.
     *
     * Menghapus kecamatan (soft delete). Hanya admin dan operator (Bearer token).
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan kecamatan.
     *
     * Memulihkan kecamatan yang terhapus (soft delete). Hanya admin (Bearer token).
     */
    #[Response(404, description: 'Data kecamatan yang dihapus tidak ditemukan.')]
    #[Response(409, description: 'Kota/kabupaten induk masih terhapus.')]
    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        if (City::withTrashed()->whereKey($district->city_id)->whereNotNull('deleted_at')->exists()) {
            return response()->json(['message' => 'City is deleted.'], 409);
        }

        $district->restore();

        return new DistrictResource($district);
    }
}