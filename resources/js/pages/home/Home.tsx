import { Link } from '@inertiajs/react';
import { PublicLayout } from '@/layouts/web/PublicLayout';

export default function Home() {
    return (
        <PublicLayout>
            {/* Hero Section - Full Screen */}
            <section className="relative w-full h-screen overflow-hidden">
                {/* Video Background */}
                <video
                    autoPlay
                    loop
                    muted
                    playsInline
                    className="absolute inset-0 w-full h-full object-cover z-10"
                    poster="/images/sliders/login/1.webp"
                >
                    <source src="/media/video/backgrounds/video_4.mp4" type="video/mp4" />
                    <source src="/media/video/backgrounds/video_99.mp4" type="video/mp4" />
                    Your browser does not support the video tag.
                </video>

                {/* Overlay for better text readability */}
                <div className="absolute inset-0 bg-black bg-opacity-40"></div>

                {/* Main Content */}
                <div className="relative z-10 flex flex-col h-full">
                    {/* Centered Content - Adjusted to leave space for bottom info */}
                    <div className="flex-1 flex flex-col items-center justify-center text-center text-white px-4 pb-32">
                        <h1 className="text-4xl md:text-6xl lg:text-7xl font-bold mb-4 md:mb-6">
                            HOLOCRON
                        </h1>
                        <p className="text-lg md:text-xl lg:text-2xl mb-6 md:mb-8 max-w-2xl">
                            Descubre y participa en los mejores eventos deportivos
                        </p>

                        {/* Action Buttons */}
                        <div className="flex flex-col gap-3 justify-center items-center">
                            <Link
                                href="/events"
                                className="font-primary bg-yellow-400 hover:bg-yellow-300 text-gray-900 px-6 md:px-8 py-3 rounded-full font-bold text-base md:text-lg transition duration-300"
                            >
                                VER EVENTOS
                            </Link>
                            <Link
                                href="/events/create"
                                className="font-primary bg-yellow-400 hover:bg-yellow-300 text-gray-900 px-6 md:px-8 py-3 rounded-full font-semibold text-sm transition duration-300"
                            >
                                CREAR EVENTO
                            </Link>
                        </div>
                    </div>

                    {/* Next Event Info - Fixed at bottom, always visible */}
                    <div className="absolute bottom-0 left-0 right-0 bg-gray-900 bg-opacity-95 text-white p-4">
                        <div className="flex flex-col md:flex-row justify-between items-center max-w-7xl mx-auto">
                            <div className="flex flex-col md:flex-row items-center space-x-0 md:space-x-6 space-y-2 md:space-y-0 text-center md:text-left">
                                <span className="font-semibold text-yellow-400 text-sm md:text-base">PRÓXIMO EVENTO</span>
                                <span className="hidden md:block text-gray-400">|</span>
                                <span className="text-white font-medium text-sm md:text-base">Carrera Vitamina Visual</span>
                                <span className="hidden md:block text-gray-400">|</span>
                                <span className="text-white text-sm md:text-base">04/DICIEMBRE/2023</span>
                            </div>
                            <Link
                                href={route('register')}
                                className="mt-3 md:mt-0 bg-blue-600 px-4 md:px-6 py-2 md:py-3 rounded-lg hover:bg-blue-500 text-white font-semibold text-sm md:text-base transition duration-300"
                            >
                                REGÍSTRATE
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            {/* Additional content will go here when you add more sections */}
        </PublicLayout>
    );
}
