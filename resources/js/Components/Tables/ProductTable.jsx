import React from 'react';

// Memberikan default value products = [] agar tidak error .map()
const ProductTable = ({ products = [], onEdit, onUpdateStock }) => {
    
    // Tampilan jika data benar-benar kosong
    if (products.length === 0) {
        return (
            <div className="text-center py-12 bg-white rounded-lg border border-gray-100">
                <p className="text-gray-500">Belum ada produk terdaftar.</p>
            </div>
        );
    }

    return (
        <div className="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-100">
            <table className="w-full text-left">
                <thead className="bg-gray-50 border-b border-gray-100">
                    <tr className="text-gray-500 text-sm uppercase tracking-wider">
                        <th className="px-6 py-4 font-medium">Produk</th>
                        <th className="px-6 py-4 font-medium">Kategori</th>
                        <th className="px-6 py-4 font-medium text-right">Harga Jual</th>
                        <th className="px-6 py-4 font-medium text-center">Stok</th>
                        <th className="px-6 py-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody className="divide-y divide-gray-100 bg-white">
                    {products.map((product) => (
                        <tr key={product.id} className="hover:bg-gray-50 transition-colors">
                            <td className="px-6 py-4 flex items-center gap-3">
                                <div className="h-10 w-10 rounded bg-gray-100 overflow-hidden shrink-0">
                                    {product.image ? (
                                        <img src={`/storage/${product.image}`} className="object-cover h-full w-full" alt={product.name} />
                                    ) : (
                                        <div className="h-full w-full flex items-center justify-center text-gray-400 text-xs">No Image</div>
                                    )}
                                </div>
                                <span className="font-medium text-gray-900">{product.name}</span>
                            </td>
                            <td className="px-6 py-4 text-gray-600">{product.category?.name || 'Tanpa Kategori'}</td>
                            <td className="px-6 py-4 text-right font-semibold text-gray-900">
                                Rp {new Intl.NumberFormat('id-ID').format(product.selling_price)}
                            </td>
                            <td className="px-6 py-4 text-center">
                                <span className={`px-3 py-1 rounded-full text-xs font-bold ${
                                    product.stock_quantity <= product.min_stock 
                                    ? 'bg-red-100 text-red-700' 
                                    : 'bg-emerald-100 text-emerald-700'
                                }`}>
                                    {product.stock_quantity} {product.track_stock ? '' : '(Unlimited)'}
                                </span>
                            </td>
                            <td className="px-6 py-4 text-right space-x-3">
                                <button 
                                    onClick={() => onUpdateStock(product)} 
                                    className="text-indigo-600 hover:text-indigo-900 text-sm font-semibold transition-colors"
                                >
                                    Stok
                                </button>
                                <button 
                                    onClick={() => onEdit(product)} 
                                    className="text-gray-600 hover:text-gray-900 text-sm font-semibold transition-colors"
                                >
                                    Edit
                                </button>
                            </td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
};

export default ProductTable;