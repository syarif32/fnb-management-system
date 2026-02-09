import React, { useState, useEffect } from 'react';

// --- MOCK INERTIA & ROUTING (Untuk Kelancaran Pratinjau Canvas) ---
// Di lingkungan produksi asli Anda, impor ini akan tetap menggunakan '@inertiajs/react'
const Head = ({ title }) => {
    useEffect(() => {
        if (typeof document !== 'undefined') document.title = title || 'Inventory';
    }, [title]);
    return null;
};

const usePage = () => ({
    props: {
        flash: { message: null },
        auth: { user: { name: 'Admin Warung' } }
    }
});

const useForm = (initialValues) => {
    const [data, setDataValues] = useState(initialValues);
    return {
        data,
        setData: (key, value) => {
            if (typeof key === 'object') {
                setDataValues(prev => ({ ...prev, ...key }));
            } else {
                setDataValues(prev => ({ ...prev, [key]: value }));
            }
        },
        post: (url, options) => { 
            console.log('Simpan data ke:', url, data); 
            setTimeout(() => options?.onSuccess?.(), 500);
        },
        put: (url, options) => { 
            console.log('Update data ke:', url, data); 
            setTimeout(() => options?.onSuccess?.(), 500);
        },
        processing: false,
        errors: {},
        reset: () => setDataValues(initialValues)
    };
};

const route = (name, params) => {
    return `/${name}${params ? '/' + params : ''}`;
};

// --- KOMPONEN UI INTERNAL ---

const Card = ({ children, className = '', title }) => (
    <div className={`bg-white rounded-2xl shadow-sm border border-gray-100 p-6 ${className}`}>
        {title && <h3 className="text-lg font-bold text-gray-800 mb-4">{title}</h3>}
        {children}
    </div>
);

const Button = ({ children, onClick, className = '', disabled, type = 'button', variant = 'primary' }) => {
    const baseStyle = "px-4 py-2 rounded-xl font-medium transition-all active:scale-95 disabled:opacity-50 flex items-center justify-center gap-2";
    const variants = {
        primary: "bg-indigo-600 text-white hover:bg-indigo-700 shadow-md shadow-indigo-200",
        secondary: "bg-white border border-gray-300 text-gray-700 hover:bg-gray-50",
        danger: "bg-red-500 text-white hover:bg-red-600"
    };
    return (
        <button type={type} onClick={onClick} disabled={disabled} className={`${baseStyle} ${variants[variant]} ${className}`}>
            {children}
        </button>
    );
};

const Modal = ({ show, onClose, title, children, maxWidth = '2xl' }) => {
    if (!show) return null;
    const widthClass = {
        sm: 'max-w-sm', md: 'max-w-md', lg: 'max-w-lg', xl: 'max-w-xl', '2xl': 'max-w-2xl'
    }[maxWidth];

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div className={`bg-white w-full ${widthClass} rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200`}>
                {title && (
                    <div className="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
                        <h2 className="text-xl font-bold text-gray-800">{title}</h2>
                        <button onClick={onClose} className="text-gray-400 hover:text-gray-600 p-1">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                )}
                <div className="p-6">{children}</div>
            </div>
        </div>
    );
};

// --- FORM KOMPONEN ---

const CategoryForm = ({ storeId, onSuccess }) => {
    const { data, setData, post, processing, errors, reset } = useForm({
        store_id: storeId,
        name: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('categories.store'), {
            onSuccess: () => { reset(); onSuccess(); }
        });
    };

    return (
        <form onSubmit={submit} className="space-y-4">
            <div>
                <label className="block text-sm font-semibold text-gray-700">Nama Kategori</label>
                <input 
                    type="text" 
                    className="mt-1 block w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Contoh: Makanan, Minuman..."
                    value={data.name}
                    onChange={e => setData('name', e.target.value)}
                />
                {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
            </div>
            <Button type="submit" disabled={processing} className="w-full">Simpan Kategori</Button>
        </form>
    );
};

const ProductForm = ({ product, categories, storeId, onSuccess }) => {
    const { data, setData, post, processing, errors, reset } = useForm({
        _method: product ? 'PUT' : 'POST',
        store_id: storeId,
        category_id: product?.category_id || '',
        name: product?.name || '',
        cost_price: product?.cost_price || 0,
        selling_price: product?.selling_price || 0,
        stock_quantity: product?.stock_quantity || 0,
        track_stock: product?.track_stock ?? true,
    });

    const submit = (e) => {
        e.preventDefault();
        const url = product ? route('products.update', product.id) : route('products.store');
        post(url, { onSuccess: () => { reset(); onSuccess(); } });
    };

    return (
        <form onSubmit={submit} className="space-y-4">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div className="col-span-full">
                    <label className="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input 
                        type="text" 
                        className="mt-1 block w-full rounded-xl border-gray-300" 
                        value={data.name} 
                        onChange={e => setData('name', e.target.value)} 
                    />
                </div>
                <div>
                    <label className="block text-sm font-medium text-gray-700">Kategori</label>
                    <select 
                        className="mt-1 block w-full rounded-xl border-gray-300" 
                        value={data.category_id} 
                        onChange={e => setData('category_id', e.target.value)}
                    >
                        <option value="">Pilih Kategori</option>
                        {categories.map(cat => <option key={cat.id} value={cat.id}>{cat.name}</option>)}
                    </select>
                </div>
                <div>
                    <label className="block text-sm font-medium text-gray-700">Harga Jual</label>
                    <input 
                        type="number" 
                        className="mt-1 block w-full rounded-xl border-gray-300" 
                        value={data.selling_price} 
                        onChange={e => setData('selling_price', Number(e.target.value))} 
                    />
                </div>
            </div>
            <Button type="submit" disabled={processing} className="w-full">
                {product ? 'Perbarui Produk' : 'Simpan Produk'}
            </Button>
        </form>
    );
};

// --- HALAMAN UTAMA (App) ---

const App = ({ auth, products = [], categories = [], store }) => {
    const { props } = usePage();
    const flash = props.flash || {};
    
    const [showProductModal, setShowProductModal] = useState(false);
    const [selectedProduct, setSelectedProduct] = useState(null);
    const [showCategoryModal, setShowCategoryModal] = useState(false);

    // Data dummy untuk visualisasi pratinjau jika props kosong
    const displayProducts = products.length > 0 ? products : [
        { id: 1, name: 'Mie Kopyok Spesial', category: { name: 'Makanan' }, selling_price: 15000, stock_quantity: 25 },
        { id: 2, name: 'Es Teh Manis', category: { name: 'Minuman' }, selling_price: 5000, stock_quantity: 100 }
    ];

    const openAddProductModal = () => {
        setSelectedProduct(null);
        setShowProductModal(true);
    };

    const openEditProductModal = (product) => {
        setSelectedProduct(product);
        setShowProductModal(true);
    };

    return (
        <div className="min-h-screen bg-gray-50 p-6 font-sans">
            <Head title="Manajemen Inventory" />

            <div className="max-w-7xl mx-auto space-y-6">
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900 flex items-center gap-2">
                            📦 Inventory & Menu
                        </h1>
                        <p className="text-gray-600">Kelola daftar menu dan stok warung {store?.name || 'Ibu'}.</p>
                    </div>

                    <div className="flex items-center gap-3">
                        <Button variant="secondary" onClick={() => setShowCategoryModal(true)}>
                            <span className="text-lg">+</span> Kategori
                        </Button>
                        <Button onClick={openAddProductModal}>
                            <span className="text-lg">+</span> Tambah Produk
                        </Button>
                    </div>
                </div>

                {flash?.message && (
                    <div className="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl font-medium shadow-sm animate-in slide-in-from-top-4">
                        ✅ {flash.message}
                    </div>
                )}

                <Card>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left">
                            <thead>
                                <tr className="text-xs uppercase text-gray-400 border-b tracking-wider">
                                    <th className="py-4 px-4 font-semibold">Produk</th>
                                    <th className="py-4 px-4 font-semibold">Kategori</th>
                                    <th className="py-4 px-4 font-semibold">Harga</th>
                                    <th className="py-4 px-4 font-semibold">Stok</th>
                                    <th className="py-4 px-4 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-50">
                                {displayProducts.map(product => (
                                    <tr key={product.id} className="hover:bg-gray-50/50 transition-colors group">
                                        <td className="py-4 px-4">
                                            <div className="font-bold text-gray-800">{product.name}</div>
                                        </td>
                                        <td className="py-4 px-4">
                                            <span className="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-bold border border-indigo-100">
                                                {product.category?.name || 'Umum'}
                                            </span>
                                        </td>
                                        <td className="py-4 px-4 font-medium text-gray-600">
                                            Rp {new Intl.NumberFormat('id-ID').format(product.selling_price)}
                                        </td>
                                        <td className="py-4 px-4">
                                            <div className="flex items-center gap-2">
                                                <div className={`h-2 w-2 rounded-full ${product.stock_quantity < 10 ? 'bg-red-500 animate-pulse' : 'bg-emerald-500'}`}></div>
                                                <span className={`font-bold ${product.stock_quantity < 10 ? 'text-red-600' : 'text-gray-700'}`}>
                                                    {product.stock_quantity}
                                                </span>
                                            </div>
                                        </td>
                                        <td className="py-4 px-4 text-right">
                                            <button 
                                                onClick={() => openEditProductModal(product)} 
                                                className="text-indigo-600 hover:text-indigo-800 font-bold text-sm bg-indigo-50 px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity"
                                            >
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                                {displayProducts.length === 0 && (
                                    <tr>
                                        <td colSpan="5" className="py-24 text-center">
                                            <div className="text-gray-300 text-5xl mb-4">🍽️</div>
                                            <div className="text-gray-400 font-medium">Belum ada data produk tersedia.</div>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </Card>

                {/* Modal Tambah Kategori */}
                <Modal 
                    show={showCategoryModal} 
                    onClose={() => setShowCategoryModal(false)} 
                    title="Tambah Kategori" 
                    maxWidth="md"
                >
                    <CategoryForm 
                        storeId={store?.id} 
                        onSuccess={() => setShowCategoryModal(false)} 
                    />
                </Modal>

                {/* Modal Tambah/Edit Produk */}
                <Modal 
                    show={showProductModal} 
                    onClose={() => setShowProductModal(false)} 
                    title={selectedProduct ? 'Edit Menu Warung' : 'Tambah Menu Baru'}
                >
                    <ProductForm 
                        product={selectedProduct} 
                        categories={categories} 
                        storeId={store?.id} 
                        onSuccess={() => setShowProductModal(false)} 
                    />
                </Modal>
            </div>
        </div>
    );
};

export default App;