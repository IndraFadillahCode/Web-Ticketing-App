<x-layouts.admin title="Edit Lokasi">
    <div class="container mx-auto p-10">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Edit Lokasi</h2>

                <form method="POST" action="{{ route('admin.lokasi.update', $lokasi->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Nama Lokasi</span>
                        </label>
                        <input type="text" name="nama_lokasi" class="input input-bordered w-full" value="{{ $lokasi->nama_lokasi }}" required>
                    </div>

                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.lokasi.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>