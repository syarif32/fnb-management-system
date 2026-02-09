import React from 'react';
import { Head, useForm, usePage } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import Card from '@/Components/UI/Card';
import Button from '@/Components/UI/Button';
import { 
    BuildingStorefrontIcon, 
    ClockIcon, 
    CalculatorIcon, 
    MapPinIcon 
} from '@heroicons/react/24/outline';

const Settings = ({ auth, store, attendance_settings }) => {
    const { props } = usePage();
const flash = props.flash || {};
    // Menggabungkan profil, operasional, geofence, dan pajak dalam satu form
    const { data, setData, put, processing, errors } = useForm({
        name: store?.name || '',
        address: store?.address || '',
        opening_time: store?.opening_time || '',
        closing_time: store?.closing_time || '',
        geofence_radius: store?.geofence_radius || 100,
        grace_period: attendance_settings?.grace_period || 15,
        // Tambahan Fitur Pajak & Service Charge Dinamis
        tax_percentage: store?.tax_percentage || 0,
        service_charge_percentage: store?.service_charge_percentage || 0,
    });

    const submit = (e) => {
        e.preventDefault();
        // Mengirim ke route stores.update
        put(route('stores.update', store.id), {
            preserveScroll: true,
            onSuccess: () => alert('Pengaturan berhasil diperbarui!'),
        });
    };

    return (
        <AuthenticatedLayout auth={auth}>
            <Head title="Pengaturan Toko" />

            <div className="max-w-4xl mx-auto space-y-6 pb-20">
                <div>
                    <h1 className="text-2xl font-bold text-gray-900">Pengaturan Outlet</h1>
                    <p className="text-gray-600">Kelola identitas, pajak, dan aturan operasional dalam satu tempat.</p>
                </div>

                {flash?.message && (
    <div className="p-4 bg-green-50 text-green-700 rounded-xl border border-green-100 font-medium">
        ✅ {flash.message}
    </div>
)}

                <form onSubmit={submit} className="space-y-6">
                    
                    {/* 1. Profil & Lokasi */}
                    <Card>
                        <div className="flex items-center gap-2 mb-4 border-b pb-2">
                            <BuildingStorefrontIcon className="h-5 w-5 text-indigo-600" />
                            <h2 className="font-bold text-gray-800">Profil & Lokasi Toko</h2>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div className="col-span-2">
                                <label className="block text-sm font-medium text-gray-700">Nama Toko</label>
                                <input 
                                    type="text" 
                                    value={data.name}
                                    onChange={e => setData('name', e.target.value)}
                                    className="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                />
                                {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
                            </div>
                            <div className="col-span-2">
                                <label className="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                                <textarea 
                                    rows="3"
                                    value={data.address}
                                    onChange={e => setData('address', e.target.value)}
                                    className="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                />
                            </div>
                        </div>
                    </Card>

                    {/* 2. Pajak & Biaya (Fitur Dinamis Baru) */}
                    <Card>
                        <div className="flex items-center gap-2 mb-4 border-b pb-2">
                            <CalculatorIcon className="h-5 w-5 text-indigo-600" />
                            <h2 className="font-bold text-gray-800">Biaya & Pajak Dinamis</h2>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Pajak Restoran (%)</label>
                                <div className="mt-1 relative rounded-md shadow-sm">
                                    <input 
                                        type="number" 
                                        value={data.tax_percentage}
                                        onChange={e => setData('tax_percentage', e.target.value)}
                                        className="block w-full rounded-lg border-gray-300 pr-10 focus:ring-indigo-500"
                                    />
                                    <div className="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span className="text-gray-500 sm:text-sm">%</span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Service Charge (%)</label>
                                <div className="mt-1 relative rounded-md shadow-sm">
                                    <input 
                                        type="number" 
                                        value={data.service_charge_percentage}
                                        onChange={e => setData('service_charge_percentage', e.target.value)}
                                        className="block w-full rounded-lg border-gray-300 pr-10 focus:ring-indigo-500"
                                    />
                                    <div className="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span className="text-gray-500 sm:text-sm">%</span>
                                    </div>
                                </div>
                            </div>
                            <div className="col-span-2 bg-indigo-50 p-3 rounded-lg">
                                <p className="text-xs text-indigo-700 italic">
                                    * Tips: Set ke angka 0 untuk menonaktifkan kalkulasi pajak pada kasir POS.
                                </p>
                            </div>
                        </div>
                    </Card>

                    {/* 3. Jam Operasional & Absensi */}
                    <Card>
                        <div className="flex items-center gap-2 mb-4 border-b pb-2">
                            <ClockIcon className="h-5 w-5 text-indigo-600" />
                            <h2 className="font-bold text-gray-800">Operasional & Absensi</h2>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Jam Buka</label>
                                <input 
                                    type="time" 
                                    value={data.opening_time}
                                    onChange={e => setData('opening_time', e.target.value)}
                                    className="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Jam Tutup</label>
                                <input 
                                    type="time" 
                                    value={data.closing_time}
                                    onChange={e => setData('closing_time', e.target.value)}
                                    className="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Radius Geofence (Meter)</label>
                                <div className="mt-1 relative">
                                    <input 
                                        type="number" 
                                        value={data.geofence_radius}
                                        onChange={e => setData('geofence_radius', e.target.value)}
                                        className="block w-full rounded-lg border-gray-300"
                                    />
                                    <MapPinIcon className="absolute right-3 top-2.5 h-5 w-5 text-gray-400" />
                                </div>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Toleransi Absen (Menit)</label>
                                <input 
                                    type="number" 
                                    value={data.grace_period}
                                    onChange={e => setData('grace_period', e.target.value)}
                                    className="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"
                                />
                            </div>
                        </div>
                    </Card>

                    <div className="flex justify-end gap-4">
                        <Button type="submit" disabled={processing} className="px-8 shadow-lg shadow-indigo-200">
                            {processing ? 'Menyimpan...' : 'Simpan Semua Perubahan'}
                        </Button>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
};

export default Settings;