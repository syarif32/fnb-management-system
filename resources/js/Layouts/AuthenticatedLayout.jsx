import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { 
    HomeIcon, 
    ShoppingCartIcon, 
    CubeIcon, 
    IdentificationIcon, 
    ChartPieIcon, 
    Bars3Icon, 
    XMarkIcon,
    Cog6ToothIcon // Tambahkan icon ini
} from '@heroicons/react/24/outline';

const AuthenticatedLayout = ({ children, auth }) => {
    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const { url } = usePage(); // Untuk mendeteksi menu aktif

    const navigation = [
        { name: 'Dashboard', href: route('dashboard'), icon: HomeIcon },
        { name: 'Kasir (POS)', href: route('pos'), icon: ShoppingCartIcon },
        { name: 'Inventory', href: route('inventory'), icon: CubeIcon },
        { name: 'Absensi', href: route('attendance.index'), icon: IdentificationIcon }, 
        { name: 'Laporan', href: route('reports.index'), icon: ChartPieIcon },
        { name: 'Pengaturan', href: route('settings.index'), icon: Cog6ToothIcon }, 
    ];

    return (
        <div className="min-h-screen bg-gray-100 flex">
            {/* Sidebar */}
            <aside className={`fixed inset-y-0 left-0 z-50 w-64 bg-indigo-900 text-white transform transition-transform duration-300 lg:translate-x-0 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'}`}>
                <div className="p-6 text-2xl font-bold border-b border-indigo-800 flex items-center gap-2">
                    <span className="bg-white p-1 rounded-lg text-indigo-900 text-xl">☕</span>
                    FnB System
                </div>
                <nav className="mt-6 px-4 space-y-2">
                    {navigation.map((item) => {
                        const isActive = url.startsWith(new URL(item.href).pathname);
                        return (
                            <Link
                                key={item.name}
                                href={item.href}
                                className={`flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 ${
                                    isActive 
                                    ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/50' 
                                    : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'
                                }`}
                            >
                                <item.icon className={`h-6 w-6 ${isActive ? 'text-white' : 'text-indigo-400'}`} />
                                <span className="font-medium">{item.name}</span>
                            </Link>
                        );
                    })}
                </nav>
            </aside>

            {/* Main Content Area */}
            <div className="flex-1 lg:ml-64 flex flex-col">
                <header className="h-16 bg-white shadow-sm flex items-center justify-between px-6 sticky top-0 z-40">
                    <button onClick={() => setIsSidebarOpen(!isSidebarOpen)} className="lg:hidden text-gray-500 hover:bg-gray-100 p-2 rounded-lg">
                        {isSidebarOpen ? <XMarkIcon className="h-6 w-6" /> : <Bars3Icon className="h-6 w-6" />}
                    </button>
                    
                    <div className="flex items-center gap-4 ml-auto">
                        <div className="text-right hidden sm:block">
                            <p className="text-sm font-bold text-gray-800">{auth?.user?.name || 'User'}</p>
                            <p className="text-xs text-gray-500">Administrator</p>
                        </div>
                        <div className="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black shadow-md border-2 border-indigo-100">
                            {auth?.user?.name?.charAt(0).toUpperCase() || '?'}
                        </div>
                    </div>
                </header>

                <main className="p-6 bg-gray-50 min-h-[calc(100vh-64px)]">
                    {children}
                </main>
            </div>
        </div>
    );
};

export default AuthenticatedLayout;