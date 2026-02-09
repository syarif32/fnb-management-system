import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import Card from '@/Components/UI/Card';
import { 
    CurrencyDollarIcon, 
    ShoppingCartIcon, 
    UsersIcon, 
    ExclamationTriangleIcon 
} from '@heroicons/react/24/outline';

const Dashboard = ({ auth, store, stats, recent_transactions }) => {
    return (
        <AuthenticatedLayout auth={auth}>
            <Head title="Dashboard" />
            
            <div className="max-w-7xl mx-auto">
                {/* Header */}
                <div className="mb-8">
                    <h1 className="text-2xl font-bold text-gray-900">
                        Ringkasan Toko: {store?.name || 'Pilih Toko'}
                    </h1>
                    <p className="text-gray-600">Pantau performa bisnis Anda hari ini.</p>
                </div>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <Card className="border-l-4 border-l-emerald-500">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-500">Profit Hari Ini</p>
                                <p className="text-2xl font-bold text-gray-900">
                                    Rp {new Intl.NumberFormat('id-ID').format(stats?.daily_profit || 0)}
                                </p>
                            </div>
                            <CurrencyDollarIcon className="h-10 w-10 text-emerald-500 opacity-20" />
                        </div>
                    </Card>

                    <Card className="border-l-4 border-l-indigo-500">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-500">Transaksi</p>
                                <p className="text-2xl font-bold text-gray-900">{stats?.today_transactions || 0}</p>
                            </div>
                            <ShoppingCartIcon className="h-10 w-10 text-indigo-500 opacity-20" />
                        </div>
                    </Card>

                    <Card className="border-l-4 border-l-orange-500">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-500">Stok Menipis</p>
                                <p className="text-2xl font-bold text-gray-900">{stats?.low_stock_products || 0}</p>
                            </div>
                            <ExclamationTriangleIcon className="h-10 w-10 text-orange-500 opacity-20" />
                        </div>
                    </Card>

                    <Card className="border-l-4 border-l-blue-500">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-500">Staf Aktif</p>
                                <p className="text-2xl font-bold text-gray-900">{stats?.active_staff_count || 0}</p>
                            </div>
                            <UsersIcon className="h-10 w-10 text-blue-500 opacity-20" />
                        </div>
                    </Card>
                </div>

                {/* Recent Transactions Table */}
                <Card title="Transaksi Terbaru">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left">
                            <thead>
                                <tr className="text-gray-400 text-sm uppercase tracking-wider">
                                    <th className="pb-4 font-medium">Invoice</th>
                                    <th className="pb-4 font-medium">Kasir</th>
                                    <th className="pb-4 font-medium">Total</th>
                                    <th className="pb-4 font-medium text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {recent_transactions?.map((trx) => (
                                    <tr key={trx.id} className="text-gray-700">
                                        <td className="py-4 font-medium">#{trx.invoice_number}</td>
                                        <td className="py-4">{trx.cashier?.name}</td>
                                        <td className="py-4">Rp {new Intl.NumberFormat('id-ID').format(trx.total_amount)}</td>
                                        <td className="py-4 text-right">
                                            <span className="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                Lunas
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
};

export default Dashboard;