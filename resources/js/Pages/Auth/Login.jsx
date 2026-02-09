import React from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import Button from '@/Components/UI/Button';
import Card from '@/Components/UI/Card';

const Login = () => {
    // Hook useForm dari Inertia untuk menangani input dan error dari backend
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('login'));
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100 px-4">
            <Head title="Log In" />

            <div className="w-full max-w-md">
                <div className="text-center mb-8">
                    <h1 className="text-3xl font-bold text-indigo-900">FnB System</h1>
                    <p className="text-gray-600 mt-2">Silakan masuk ke akun kasir atau admin Anda</p>
                </div>

                <Card className="p-8 shadow-xl">
                    <form onSubmit={submit} className="space-y-6">
                        {/* Email Input */}
                        <div>
                            <label className="block text-sm font-medium text-gray-700">Email Address</label>
                            <input
                                type="email"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                                className={`mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 ${
                                    errors.email ? 'border-red-500' : ''
                                }`}
                                placeholder="nama@toko.com"
                                required
                            />
                            {errors.email && (
                                <p className="mt-1 text-xs text-red-600">{errors.email}</p>
                            )}
                        </div>

                        {/* Password Input */}
                        <div>
                            <div className="flex justify-between">
                                <label className="block text-sm font-medium text-gray-700">Password</label>
                                <a href="#" className="text-xs text-indigo-600 hover:underline">Lupa Password?</a>
                            </div>
                            <input
                                type="password"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                className={`mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 ${
                                    errors.password ? 'border-red-500' : ''
                                }`}
                                placeholder="••••••••"
                                required
                            />
                            {errors.password && (
                                <p className="mt-1 text-xs text-red-600">{errors.password}</p>
                            )}
                        </div>

                        {/* Remember Me */}
                        <div className="flex items-center">
                            <input
                                type="checkbox"
                                checked={data.remember}
                                onChange={(e) => setData('remember', e.target.checked)}
                                className="h-4 w-4 text-indigo-600 rounded border-gray-300"
                            />
                            <span className="ml-2 text-sm text-gray-600">Ingat perangkat ini</span>
                        </div>

                        {/* Submit Button */}
                        <Button
                            type="submit"
                            className="w-full py-3 text-lg"
                            disabled={processing}
                        >
                            {processing ? 'Mencoba Masuk...' : 'Masuk Sekarang'}
                        </Button>
                    </form>
                </Card>

                <p className="text-center mt-6 text-sm text-gray-500">
                    Belum punya akun? <Link href="#" className="text-indigo-600 font-semibold hover:underline">Hubungi Admin</Link>
                </p>
            </div>
        </div>
    );
}; 

export default Login;