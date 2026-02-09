import React, { useState, useEffect } from 'react';
import { Head } from '@inertiajs/react';
import Card from '@/Components/UI/Card';
import { ChartBarIcon, ArrowTrendingUpIcon, WalletIcon } from '@heroicons/react/24/outline';

const ReportPage = ({ report_data }) => {
    const formatCurrency = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(val);

    return (
        <div className="py-12 bg-gray-50 min-h-screen px-4">
            <Head title="Laporan Keuangan" />

            <div className="max-w-7xl mx-auto">
                <div className="mb-8">
                    <h1 className="text-2xl font-bold text-gray-900">Analisis Laba Rugi</h1>
                    <p className="text-gray-600">Pantau kesehatan finansial bisnis Anda.</p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    {/* Revenue Card */}
                    <Card className="bg-white border-t-4 border-t-indigo-500">
                        <div className="flex items-center gap-4">
                            <div className="p-3 bg-indigo-50 rounded-lg">
                                <ChartBarIcon className="h-6 w-6 text-indigo-600" />
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Total Pendapatan</p>
                                <p className="text-xl font-bold text-gray-900">{formatCurrency(report_data?.revenue || 0)}</p>
                            </div>
                        </div>
                    </Card>

                    {/* Operational Cost Card */}
                    <Card className="bg-white border-t-4 border-t-red-500">
                        <div className="flex items-center gap-4">
                            <div className="p-3 bg-red-50 rounded-lg">
                                <WalletIcon className="h-6 w-6 text-red-600" />
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Biaya Operasional</p>
                                <p className="text-xl font-bold text-gray-900">{formatCurrency(report_data?.operational_costs || 0)}</p>
                            </div>
                        </div>
                    </Card>

                    {/* Net Profit Card */}
                    <Card className={`bg-white border-t-4 ${report_data?.net_profit >= 0 ? 'border-t-emerald-500' : 'border-t-orange-500'}`}>
                        <div className="flex items-center gap-4">
                            <div className="p-3 bg-emerald-50 rounded-lg">
                                <ArrowTrendingUpIcon className="h-6 w-6 text-emerald-600" />
                            </div>
                            <div>
                                <p className="text-sm text-gray-500">Laba Bersih</p>
                                <p className="text-xl font-bold text-emerald-600">{formatCurrency(report_data?.net_profit || 0)}</p>
                            </div>
                        </div>
                    </Card>
                </div>

                {/* Detail Breakdown */}
                <Card title="Rincian Keuangan">
                    <div className="space-y-4">
                        <div className="flex justify-between py-2 border-b">
                            <span className="text-gray-600">Total Penjualan</span>
                            <span className="font-medium">{formatCurrency(report_data?.revenue || 0)}</span>
                        </div>
                        <div className="flex justify-between py-2 border-b text-red-500">
                            <span>HPP (Modal Produk)</span>
                            <span className="font-medium">- {formatCurrency(report_data?.cogs || 0)}</span>
                        </div>
                        <div className="flex justify-between py-2 border-b font-bold text-gray-900">
                            <span>Laba Kotor</span>
                            <span>{formatCurrency(report_data?.gross_profit || 0)}</span>
                        </div>
                        <div className="flex justify-between py-2 border-b text-red-500">
                            <span>Total Biaya Operasional</span>
                            <span className="font-medium">- {formatCurrency(report_data?.operational_costs || 0)}</span>
                        </div>
                        <div className="flex justify-between py-4 text-lg font-extrabold text-indigo-600">
                            <span>Laba Bersih Akhir</span>
                            <span>{formatCurrency(report_data?.net_profit || 0)}</span>
                        </div>
                    </div>
                </Card>
            </div>
        </div>
    );
};

export default ReportPage;