import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import Button from '@/Components/UI/Button';
import Card from '@/Components/UI/Card';
import Modal from '@/Components/UI/Modal';
import ProductTable from '@/Components/Tables/ProductTable';
import ProductForm from '@/Components/Forms/ProductForm'; // Import Form yang asli

const InventoryIndex = ({ auth, products, categories, store }) => {
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [selectedProduct, setSelectedProduct] = useState(null);

    const openAddModal = () => {
        setSelectedProduct(null);
        setIsModalOpen(true);
    };

    const openEditModal = (product) => {
        setSelectedProduct(product);
        setIsModalOpen(true);
    };

    return (
        // 1. WAJIB: Bungkus dengan AuthenticatedLayout agar Sidebar muncul
        <AuthenticatedLayout auth={auth}>
            <Head title="Inventory" />

            <div className="max-w-7xl mx-auto">
                <div className="flex justify-between items-center mb-6">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">Inventory</h1>
                        <p className="text-gray-600">Kelola stok dan harga produk Anda.</p>
                    </div>
                    <Button onClick={openAddModal} className="bg-indigo-600 hover:bg-indigo-700">
                        + Tambah Produk
                    </Button>
                </div>

                <Card>
                    <ProductTable 
                        products={products} 
                        onEdit={openEditModal}
                        onUpdateStock={(p) => console.log('Update stock', p)}
                    />
                </Card>

                {/* 2. MODAL: Memuat Form Input yang sebenarnya */}
                <Modal 
                    isOpen={isModalOpen} 
                    onClose={() => setIsModalOpen(false)}
                    title={selectedProduct ? 'Edit Produk' : 'Tambah Produk Baru'}
                >
                    <ProductForm 
                        product={selectedProduct}
                        categories={categories}
                        storeId={store?.id}
                        onSuccess={() => setIsModalOpen(false)}
                    />
                </Modal>
            </div>
        </AuthenticatedLayout>
    );
};

export default InventoryIndex;