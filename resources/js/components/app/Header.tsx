import { useState } from 'react';
import { Link } from '@inertiajs/react';

import type { User } from '@/types';

export const Header = () => {

    const userJson = localStorage.getItem('user');
    const user: User | null = userJson ? JSON.parse(userJson) as User : null;


    const [isOpen, setIsOpen] = useState(false);

    const toggleMenu = () => setIsOpen(!isOpen);


    return (
        <header className="bg-gray-900 text-white p-4 flex justify-between items-center md:px-20">
            <h1 className="text-xl font-bold m-0">
                <Link href="/">
                    HOLOCRON
                </Link>
            </h1>

            <nav className="hidden md:flex space-x-4">
                <ul className="flex gap-4 m-0">
                    <li className="m-0">
                        <Link href="/events" className="text-green-400 hover:text-green-300 font-primary">EVENTOS</Link>
                    </li>
                    <li className="m-0">|</li>
                    <li className="m-0">
                        <Link href="/results" className="text-[#007bff] hover:text-gray-300 font-primary">RESULTADOS</Link>
                    </li>
                </ul>
            </nav>

            {
                user ?
                    <span>pending</span>
                    :
                    <Link href="/login" className="font-primary hidden md:block bg-gray-700 px-4 py-2 rounded hover:bg-gray-600 text-white">
                        INICIAR SESIÓN
                    </Link>
            }


            <button onClick={toggleMenu} className="md:hidden">
                <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>

            {isOpen && (
                <nav className="absolute top-16 left-0 w-full bg-gray-900 text-white md:hidden">
                    <ul className="flex flex-col space-y-4 p-4">
                        <li>
                            <Link href="#" className="text-green-400 hover:text-green-300" onClick={toggleMenu}>EVENTOS</Link>
                        </li>
                        <li>
                            <Link href="#" className="hover:text-gray-300" onClick={toggleMenu}>RESULTADOS</Link>
                        </li>
                        <li>
                            <Link href="/login" onClick={toggleMenu} className="bg-gray-700 px-4 py-2 rounded hover:bg-gray-600">
                                INICIAR SESIÓN
                            </Link>
                        </li>
                    </ul>
                </nav>
            )}
        </header>
    );
}



