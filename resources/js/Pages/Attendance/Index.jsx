import React, { useState, useEffect } from 'react';
import { Head, useForm } from '@inertiajs/react';
import Card from '@/Components/UI/Card';
import Button from '@/Components/UI/Button';
import { MapPinIcon, CameraIcon, CheckCircleIcon } from '@heroicons/react/24/outline';

const AttendancePage = ({ active_attendance = null }) => {
    const [location, setLocation] = useState({ lat: null, lng: null });
    const [error, setError] = useState(null);

    // Mengambil lokasi GPS pengguna saat ini
    useEffect(() => {
        if (!active_attendance && navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    setLocation({
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    });
                },
                (err) => setError("Izin lokasi diperlukan untuk absensi.")
            );
        }
    }, [active_attendance]);

    const { post, processing } = useForm({
        store_id: 1, // Placeholder: Harusnya dipilih dari context toko aktif
        latitude: null,
        longitude: null,
        face_data: null
    });

    const handleCheckIn = () => {
        post(route('attendance.check-in'), {
            data: {
                ...location,
                store_id: 1 // Sesuai pilihan toko
            }
        });
    };

    const handleCheckOut = () => {
        post(route('attendance.check-out', active_attendance.id));
    };

    return (
        <div className="py-12 bg-gray-50 min-h-screen px-4">
            <Head title="Absensi Kehadiran" />

            <div className="max-w-md mx-auto">
                <div className="mb-8 text-center">
                    <h1 className="text-2xl font-bold text-gray-900">Absensi Digital</h1>
                    <p className="text-gray-600">Silakan lakukan check-in di dalam radius toko.</p>
                </div>

                <Card className="text-center p-8">
                    {!active_attendance ? (
                        <div className="space-y-6">
                            <div className="flex justify-center">
                                <div className="bg-indigo-100 p-4 rounded-full">
                                    <MapPinIcon className="h-12 w-10 text-indigo-600" />
                                </div>
                            </div>
                            
                            <div>
                                <p className="text-sm text-gray-500 mb-1">Lokasi Anda Saat Ini:</p>
                                {location.lat ? (
                                    <p className="font-mono text-sm text-gray-900 bg-gray-100 p-2 rounded">
                                        {location.lat.toFixed(6)}, {location.lng.toFixed(6)}
                                    </p>
                                ) : (
                                    <p className="text-orange-500 animate-pulse">{error || 'Mencari sinyal GPS...'}</p>
                                )}
                            </div>

                            <Button 
                                className="w-full py-4 flex items-center justify-center gap-2"
                                onClick={handleCheckIn}
                                disabled={!location.lat || processing}
                            >
                                <CameraIcon className="h-5 w-5" />
                                {processing ? 'Memproses...' : 'Ambil Foto & Check-in'}
                            </Button>
                        </div>
                    ) : (
                        <div className="space-y-6">
                            <div className="flex justify-center">
                                <CheckCircleIcon className="h-20 w-20 text-emerald-500" />
                            </div>
                            <div>
                                <h2 className="text-xl font-bold text-gray-900">Anda Sedang Bertugas</h2>
                                <p className="text-gray-500">Check-in pada: {active_attendance.check_in}</p>
                            </div>
                            <Button 
                                variant="danger" 
                                className="w-full py-4"
                                onClick={handleCheckOut}
                                disabled={processing}
                            >
                                Selesai Bertugas (Check-out)
                            </Button>
                        </div>
                    )}
                </Card>

                <div className="mt-6 text-center text-xs text-gray-400">
                    <p>Pastikan koneksi internet stabil dan GPS aktif.</p>
                    <p>Data lokasi dan wajah dienkripsi sesuai standar keamanan.</p>
                </div>
            </div>
        </div>
    );
};

export default AttendancePage;