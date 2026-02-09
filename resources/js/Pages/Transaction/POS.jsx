import React, { useState, useMemo, useEffect } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm , router } from '@inertiajs/react';
import Card from '@/Components/UI/Card';
import Button from '@/Components/UI/Button';
import { 
    ShoppingCartIcon, TrashIcon, PlusIcon, 
    MinusIcon, ArchiveBoxIcon 
} from '@heroicons/react/24/outline';

const POS = ({ auth, products = [], categories = [], store }) => {
    const taxRate = Number(store.tax_percentage || 0); 
    const serviceRate = Number(store.service_charge_percentage || 0);
    const [cart, setCart] = useState([]);
    const [selectedCategory, setSelectedCategory] = useState('all');
    
    // Gunakan useForm untuk pengiriman data
    const { post, processing } = useForm();

    // Debugging: Pastikan produk masuk
    useEffect(() => {
        console.log("Jumlah Produk di State:", products.length);
        console.log("Isi Keranjang saat ini:", cart);
    }, [cart, products]);

    const { subtotal, tax, total } = useMemo(() => {
        const sub = cart.reduce((sum, item) => sum + (Number(item.selling_price) * item.quantity), 0);
        const t = sub * (taxRate / 100);
        const s = sub * (serviceRate / 100);
        return { subtotal: sub, tax: t, total: sub + t + s };
    }, [cart, taxRate, serviceRate]);
    

    const filteredProducts = products.filter(p => {
        if (selectedCategory === 'all') return true;
        return Number(p.category_id) === Number(selectedCategory);
    });

    const addToCart = (product) => {
        setCart((prevCart) => {
            const existing = prevCart.find(item => item.id === product.id);
            if (existing) {
                return prevCart.map(item => 
                    item.id === product.id ? { ...item, quantity: item.quantity + 1 } : item
                );
            }
            return [...prevCart, { ...product, quantity: 1 }];
        });
    };

    const updateQuantity = (id, amount) => {
        setCart(prev => prev.map(item => {
            if (item.id === id) {
                const newQty = item.quantity + amount;
                return newQty > 0 ? { ...item, quantity: newQty } : item;
            }
            return item;
        }));
    };

    const removeFromCart = (id) => {
        setCart(prev => prev.filter(item => item.id !== id));
    };

   const handleCheckout = () => {
    if (cart.length === 0) return alert("Keranjang Kosong!");
    
    const payload = {
        store_id: store.id,
        payment_method: 'cash',
        total_amount: total,
        items: cart.map(item => ({
            product_id: item.id,
            quantity: item.quantity,
            price: item.selling_price
        }))
    };

    // Gunakan router.post (BUKAN post dari useForm)
    router.post(route('transactions.store'), payload, {
        onSuccess: () => {
            setCart([]);
            alert('Transaksi Berhasil!');
        }
    });
};


    return (
        <AuthenticatedLayout auth={auth}>
            <Head title="Point of Sale" />
            <div className="flex flex-col lg:flex-row gap-6 -m-4 lg:-m-8 h-[calc(100vh-65px)] bg-gray-100 overflow-hidden">
                <div className="flex-1 p-6 overflow-y-auto">
                    <div className="flex justify-between items-center mb-6">
                        <h1 className="text-2xl font-bold text-gray-800">Kasir / POS</h1>
                        <div className="flex gap-2 overflow-x-auto bg-white p-1 rounded-xl shadow-sm border">
                            <button onClick={() => setSelectedCategory('all')} className={`px-4 py-2 rounded-lg text-sm font-medium ${selectedCategory === 'all' ? 'bg-indigo-600 text-white' : 'text-gray-600'}`}>Semua</button>
                            {categories.map(cat => (
                                <button key={cat.id} onClick={() => setSelectedCategory(cat.id)} className={`px-4 py-2 rounded-lg text-sm font-medium ${selectedCategory === cat.id ? 'bg-indigo-600 text-white' : 'text-gray-600'}`}>{cat.name}</button>
                            ))}
                        </div>
                    </div>

                    <div className="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 pb-10">
                        {filteredProducts.map(product => (
                            <div 
                                key={product.id} 
                                className="bg-white p-4 rounded-xl shadow-sm border-2 border-transparent hover:border-indigo-500 cursor-pointer active:scale-95 transition-all"
                                onClick={() => addToCart(product)}
                            >
                                <div className="aspect-square bg-gray-50 rounded-lg mb-3 overflow-hidden">
                                    {product.image ? <img src={`/storage/${product.image}`} className="w-full h-full object-cover" /> : <div className="w-full h-full flex items-center justify-center text-gray-300"><ArchiveBoxIcon className="w-8 h-8" /></div>}
                                </div>
                                <h3 className="font-bold text-sm truncate">{product.name}</h3>
                                <p className="text-indigo-600 font-bold">Rp {new Intl.NumberFormat('id-ID').format(product.selling_price)}</p>
                            </div>
                        ))}
                    </div>
                </div>

                <div className="w-full lg:w-96 bg-white border-l flex flex-col shadow-xl">
                    <div className="p-6 border-b font-bold text-lg flex items-center gap-2"><ShoppingCartIcon className="h-5 w-5" /> Detail Pesanan</div>
                    <div className="flex-1 overflow-y-auto p-4 space-y-3">
                        {cart.length === 0 ? <p className="text-center text-gray-400 mt-10">Keranjang Kosong</p> : cart.map(item => (
                            <div key={item.id} className="bg-gray-50 p-3 rounded-lg border">
                                <div className="flex justify-between text-sm font-bold mb-2"><span>{item.name}</span><button onClick={() => removeFromCart(item.id)}><TrashIcon className="h-4 w-4 text-red-400" /></button></div>
                                <div className="flex justify-between items-center">
                                    <div className="flex items-center gap-2 bg-white border rounded p-1">
                                        <button onClick={() => updateQuantity(item.id, -1)} className="p-1"><MinusIcon className="h-3 w-3" /></button>
                                        <span className="text-xs font-bold w-4 text-center">{item.quantity}</span>
                                        <button onClick={() => updateQuantity(item.id, 1)} className="p-1"><PlusIcon className="h-3 w-3" /></button>
                                    </div>
                                    <span className="text-sm font-bold">Rp {new Intl.NumberFormat('id-ID').format(item.selling_price * item.quantity)}</span>
                                </div>
                            </div>
                        ))}
                    </div>
                    
                    <div className="p-6 border-t bg-gray-50 space-y-3">
                        {tax > 0 && (
                            <div className="flex justify-between text-sm">
                                <span>Pajak ({taxRate}%)</span>
                                <span>Rp {new Intl.NumberFormat('id-ID').format(tax)}</span>
                            </div>
                        )}
                        <div className="flex justify-between font-bold text-xl text-indigo-900 pt-3 border-t border-dashed"><span>Total</span><span>Rp {new Intl.NumberFormat('id-ID').format(total)}</span></div>
                        <Button className="w-full py-4 text-lg mt-4 shadow-lg justify-center" onClick={handleCheckout} disabled={processing || cart.length === 0}>
                            {processing ? 'Memproses...' : 'Bayar Sekarang'}
                        </Button>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
};

export default POS;