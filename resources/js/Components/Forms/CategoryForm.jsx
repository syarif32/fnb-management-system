import React from 'react';
import { useForm } from '@inertiajs/react';
import Button from '@/Components/UI/Button';

const CategoryForm = ({ storeId, onSuccess }) => {
    const { data, setData, post, processing, errors, reset } = useForm({
        store_id: storeId,
        name: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('categories.store'), {
            onSuccess: () => {
                reset();
                onSuccess(); // Tutup modal setelah sukses
            },
        });
    };

    return (
        <form onSubmit={handleSubmit} className="p-6">
            <h2 className="text-xl font-bold text-gray-800 mb-4">Tambah Kategori Baru</h2>
            <p className="text-sm text-gray-500 mb-6">
                Contoh: Makanan, Minuman, Camilan, atau Paket Hemat.
            </p>

            <div className="space-y-4">
                <div>
                    <label className="block text-sm font-semibold text-gray-700">Nama Kategori</label>
                    <input 
                        type="text" 
                        placeholder="Masukkan nama kategori..."
                        className="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-all"
                        value={data.name}
                        onChange={e => setData('name', e.target.value)}
                        autoFocus
                    />
                    {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
                </div>
            </div>

            <div className="mt-8 flex justify-end gap-3">
                <Button 
                    type="submit" 
                    className="w-full justify-center py-3 shadow-lg shadow-indigo-100" 
                    disabled={processing}
                >
                    {processing ? 'Menyimpan...' : 'Simpan Kategori'}
                </Button>
            </div>
        </form>
    );
};

export default CategoryForm;