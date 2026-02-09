import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import Card from '@/Components/UI/Card';
import { 
    CurrencyDollarIcon, 
    ShoppingBagIcon, 
    ChartBarIcon,
    ArrowUpIcon
} from '@heroicons/react/24/outline';

export default function Index({ auth, stats, recentTransactions, bestSeller }) {
    const formatCurrency = (value) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
        }).format(value);
    };

    return (
        <AuthenticatedLayout auth={auth}>
            <Head title="Dashboard" />

            <div className="space-y-6">
                <div>
                    <h1 className="text-2xl font-bold text-gray-900">Ringkasan Hari Ini</h1>
                    <p className="text-gray-600">Pantau performa warung Mie Kopyok secara real-time.</p>
                </div>

                {/* Statistik Utama */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Card className="bg-gradient-to-br from-indigo-600 to-indigo-700 text-white border-none">
                        <div className="flex justify-between items-start">
                            <div>
                                <p className="text-indigo-100 text-sm font-medium">Omzet (Pendapatan)</p>
                                <h3 className="text-3xl font-bold mt-1">{formatCurrency(stats.total_revenue)}</h3>
                            </div>
                            <div className="p-3 bg-indigo-500/30 rounded-xl">
                                <CurrencyDollarIcon className="h-6 w-6 text-white" />
                            </div>
                        </div>
                    </Card>

                    <Card className="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white border-none">
                        <div className="flex justify-between items-start">
                            <div>
                                <p className="text-emerald-100 text-sm font-medium">Profit (Keuntungan Bersih)</p>
                                <h3 className="text-3xl font-bold mt-1">{formatCurrency(stats.total_profit)}</h3>
                            </div>
                            <div className="p-3 bg-emerald-400/30 rounded-xl">
                                <ChartBarIcon className="h-6 w-6 text-white" />
                            </div>
                        </div>
                    </Card>

                    <Card className="bg-white border-gray-100 shadow-sm">
                        <div className="flex justify-between items-start">
                            <div>
                                <p className="text-gray-500 text-sm font-medium">Menu Terlaris</p>
                                <h3 className="text-xl font-bold text-gray-800 mt-1">
                                    {bestSeller?.product_name || 'Belum ada data'}
                                </h3>
                                <p className="text-xs text-gray-400 mt-1">
                                    {bestSeller ? `${bestSeller.total_qty} Porsi terjual` : 'Lakukan transaksi pertama!'}
                                </p>
                            </div>
                            <div className="p-3 bg-orange-50 rounded-xl">
                                <ShoppingBagIcon className="h-6 w-6 text-orange-500" />
                            </div>
                        </div>
                    </Card>
                </div>

                {/* Transaksi Terakhir */}
                <div className="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div className="p-6 border-b border-gray-50">
                        <h2 className="font-bold text-gray-800">Transaksi Terakhir</h2>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left">
                            <thead className="bg-gray-50 text-gray-500 text-xs uppercase">
                                <tr>
                                    <th className="px-6 py-4">Nomor TRX</th>
                                    <th className="px-6 py-4">Metode</th>
                                    <th className="px-6 py-4">Total</th>
                                    <th className="px-6 py-4">Waktu</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-50">
                                {recentTransactions.map((trx) => (
                                    <tr key={trx.id} className="hover:bg-gray-50 transition-colors">
                                        <td className="px-6 py-4 font-medium text-gray-900">{trx.transaction_number}</td>
                                        <td className="px-6 py-4">
                                            <span className="px-2 py-1 bg-gray-100 rounded text-xs uppercase font-bold text-gray-600">
                                                {trx.payment_method}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 font-bold text-gray-800">{formatCurrency(trx.total_amount)}</td>
                                        <td className="px-6 py-4 text-gray-500 text-sm">
                                            {new Date(trx.created_at).toLocaleTimeString('id-ID')}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}