import React from 'react';
import { useForm } from '@inertiajs/react';
import Button from '@/Components/UI/Button';

const ProductForm = ({ product = null, categories = [], storeId, onSuccess }) => {
    // Menggunakan hook useForm dari Inertia untuk menangani state form dan upload file
    const { data, setData, post, processing, errors, reset } = useForm({
        _method: product ? 'PUT' : 'POST', // Spoofing method untuk update dengan file
        store_id: storeId,
        category_id: product?.category_id || '',
        name: product?.name || '',
        cost_price: product?.cost_price || 0,
        selling_price: product?.selling_price || 0,
        stock_quantity: product?.stock_quantity || 0,
        min_stock: product?.min_stock || 0,
        track_stock: product?.track_stock ?? true,
        image: null,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        
        const url = product 
            ? route('products.update', product.id) 
            : route('products.store');

        post(url, {
            onSuccess: () => {
                reset();
                onSuccess();
            },
        });
    };

    return (
        <form onSubmit={handleSubmit} className="space-y-4">
            <div>
                <label className="block text-sm font-medium text-gray-700">Nama Produk</label>
                <input 
                    type="text" 
                    value={data.name}
                    onChange={e => setData('name', e.target.value)}
                    className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                />
                {errors.name && <div className="text-red-500 text-xs mt-1">{errors.name}</div>}
            </div>

            <div className="grid grid-cols-2 gap-4">
                <div>
                    <label className="block text-sm font-medium text-gray-700">Kategori</label>
                    <select 
                        value={data.category_id}
                        onChange={e => setData('category_id', e.target.value)}
                        className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Pilih Kategori</option>
                        {categories.map(cat => (
                            <option key={cat.id} value={cat.id}>{cat.name}</option>
                        ))}
                    </select>
                </div>
                <div>
                    <label className="block text-sm font-medium text-gray-700">Foto Produk</label>
                    <input 
                        type="file" 
                        onChange={e => setData('image', e.target.files[0])}
                        className="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                    />
                </div>
            </div>

            <div className="grid grid-cols-2 gap-4">
                <div>
                    <label className="block text-sm font-medium text-gray-700">Harga Modal (HPP)</label>
                    <input 
                        type="number" 
                        value={data.cost_price}
                        onChange={e => setData('cost_price', e.target.value)}
                        className="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    />
                </div>
                <div>
                    <label className="block text-sm font-medium text-gray-700">Harga Jual</label>
                    <input 
                        type="number" 
                        value={data.selling_price}
                        onChange={e => setData('selling_price', e.target.value)}
                        className="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    />
                </div>
            </div>

            <div className="bg-gray-50 p-4 rounded-lg space-y-4">
                <div className="flex items-center">
                    <input 
                        type="checkbox" 
                        checked={data.track_stock}
                        onChange={e => setData('track_stock', e.target.checked)}
                        className="h-4 w-4 text-indigo-600 rounded border-gray-300"
                    />
                    <label className="ml-2 block text-sm text-gray-900">Lacak Stok Otomatis</label>
                </div>

                {data.track_stock && (
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-gray-700">Stok Awal</label>
                            <input 
                                type="number" 
                                value={data.stock_quantity}
                                onChange={e => setData('stock_quantity', e.target.value)}
                                className="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-gray-700">Minimum Stok</label>
                            <input 
                                type="number" 
                                value={data.min_stock}
                                onChange={e => setData('min_stock', e.target.value)}
                                className="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            />
                        </div>
                    </div>
                )}
            </div>

            <div className="pt-4">
                <Button 
                    type="submit" 
                    className="w-full justify-center py-3" 
                    disabled={processing}
                >
                    {processing ? 'Menyimpan...' : (product ? 'Update Produk' : 'Simpan Produk')}
                </Button>
            </div>
        </form>
    );
};

export default ProductForm;