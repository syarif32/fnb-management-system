import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';
import Card from '@/Components/UI/Card';
import Button from '@/Components/UI/Button';
import Modal from '@/Components/UI/Modal';

export default function Inventory({ auth, products }) {
    const [selectedProduct, setSelectedProduct] = useState(null);
    const { data, setData, post, processing, reset } = useForm({
        quantity: 0,
        type: 'in',
        notes: '',
    });

    const handleAdjust = (e) => {
        e.preventDefault();
        post(route('products.adjust-stock', selectedProduct.id), {
            onSuccess: () => {
                setSelectedProduct(null);
                reset();
            },
        });
    };

    return (
        <AuthenticatedLayout auth={auth}>
            <Head title="Manajemen Stok" />
            <div className="max-w-7xl mx-auto space-y-6">
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">Gudang & Stok</h1>
                        <p className="text-gray-600">Pantau dan sesuaikan stok bahan baku Mie Kopyok.</p>
                    </div>
                </div>

                <div className="grid grid-cols-1 gap-4">
                    {products.map((product) => (
                        <Card key={product.id} className="flex justify-between items-center">
                            <div>
                                <h4 className="font-bold text-lg">{product.name}</h4>
                                <p className="text-sm text-gray-500">SKU: {product.sku}</p>
                            </div>
                            <div className="text-right flex items-center gap-6">
                                <div>
                                    <p className="text-xs text-gray-400 uppercase">Stok Saat Ini</p>
                                    <p className={`text-2xl font-black ${product.stock_quantity < 10 ? 'text-red-500' : 'text-indigo-600'}`}>
                                        {product.stock_quantity}
                                    </p>
                                </div>
                                <Button onClick={() => setSelectedProduct(product)} variant="secondary">
                                    Update Stok
                                </Button>
                            </div>
                        </Card>
                    ))}
                </div>
            </div>

            {/* Modal Update Stok */}
            <Modal show={!!selectedProduct} onClose={() => setSelectedProduct(null)}>
                <form onSubmit={handleAdjust} className="p-6">
                    <h2 className="text-lg font-bold mb-4">Update Stok: {selectedProduct?.name}</h2>
                    
                    <div className="space-y-4">
                        <div>
                            <label className="block text-sm font-medium">Jenis Penyesuaian</label>
                            <select 
                                className="w-full rounded-lg border-gray-300"
                                value={data.type}
                                onChange={e => setData('type', e.target.value)}
                            >
                                <option value="in">Barang Masuk (Belanja)</option>
                                <option value="out">Barang Keluar</option>
                                <option value="damage">Barang Rusak/Basi</option>
                                <option value="adjustment">Koreksi Stok (Opname)</option>
                            </select>
                        </div>

                        <div>
                            <label className="block text-sm font-medium">Jumlah</label>
                            <input 
                                type="number" 
                                className="w-full rounded-lg border-gray-300"
                                value={data.quantity}
                                onChange={e => setData('quantity', e.target.value)}
                            />
                        </div>

                        <div>
                            <label className="block text-sm font-medium">Catatan</label>
                            <textarea 
                                className="w-full rounded-lg border-gray-300"
                                value={data.notes}
                                onChange={e => setData('notes', e.target.value)}
                                placeholder="Contoh: Belanja di pasar, Mie pecah, dll"
                            />
                        </div>
                    </div>

                    <div className="mt-6 flex justify-end gap-3">
                        <Button type="button" variant="secondary" onClick={() => setSelectedProduct(null)}>Batal</Button>
                        <Button disabled={processing}>Simpan Perubahan</Button>
                    </div>
                </form>
            </Modal>
        </AuthenticatedLayout>
    );
}