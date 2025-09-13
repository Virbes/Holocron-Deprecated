import { Link } from '@inertiajs/react';
import { DropdownUser } from '@/components/app/auth/DropdownUser';
import { useToggle } from '@/hooks/useToggle';
import ShinyText from '@/components/reactbits/ShinyText';


const links = [
    {
        label: 'Eventos',
        href: route('admin.events')
    },

    {
        label: 'Resultados',
        href: '#'
    },
    {
        label: 'Servicios',
        href: '#'
    },
    {
        label: 'Usuarios',
        href: route('admin.users')
    }
]

export const Header = () => {
    const [isOpen, toggleMenu] = useToggle(false);

    return (
        <header className="bg-gray-700 text-white flex justify-between items-center md:px-20 md:py-3">
            <h1 className="text-xl font-bold m-0">
                <Link href={route('admin.dashboard')}>
                    <ShinyText text="HOLOCRON" disabled={false} speed={25} />
                </Link>
            </h1>


            <nav className="hidden md:flex space-x-4">
                <ul className="flex m-0">
                    {links.map((link, index) => (
                        <li key={index} className="hover:bg-gray-800 rounded-md">
                            <Link href={link.href} className="block text-gray-300 hover:text-gray-300 font-primary px-4 py-1">{link.label}</Link>
                        </li>
                    ))}
                </ul>
            </nav>

            <DropdownUser />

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
                            <Link href={route('login')} onClick={toggleMenu} className="bg-gray-700 px-4 py-2 rounded hover:bg-gray-600">
                                INICIAR SESIÓN
                            </Link>
                        </li>
                    </ul>
                </nav>
            )}
        </header>
    );
}



