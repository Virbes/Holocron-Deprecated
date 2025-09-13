import { Link } from '@inertiajs/react';
import { PublicLayout } from '@/layouts/web/public/PublicLayout';
import { TypeAnimation } from 'react-type-animation';
import { NextEvent } from './NextEvent';

import type { Event } from '@/types';

interface Props {
    nextEvent: Event | null;
}

export default function Home({ nextEvent }: Props) {
    return (
        <PublicLayout>
            {/* Hero Section - Full Screen */}
            <section className="relative w-full h-[calc(100vh-60px)] overflow-hidden">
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

                        <TypeAnimation
                            sequence={[
                                'El tiempo corre, tú decides cómo lo vives.',
                                10000,
                                'El tiempo corre, no lo dejes escapar.',
                                10000,
                                'El tiempo corre, vive cada instante.',
                                10000,
                                'El tiempo corre, haz que cuente.',
                                10000,
                                'El tiempo corre, no esperes el momento perfecto.',
                                10000,
                                'El tiempo corre, aprovecha cada oportunidad.',
                                10000,
                                'El tiempo corre, crea recuerdos.',
                                10000,
                                'El tiempo corre, atrévete a soñar.',
                                10000,
                                'El tiempo corre, sé protagonista de tu historia.',
                                10000,
                                'El tiempo corre, avanza hacia tus metas.',
                                10000,
                                'El tiempo corre, escribe tu propio destino.',
                                10000,
                            ]}
                            wrapper="span"
                            speed={50}
                            className="text-4xl md:text-6xl lg:text-6xl font-bold w-5/12"
                            repeat={Infinity}
                        />


                        {/* Action Buttons */}
                        <div className="flex flex-col gap-3 justify-center items-center mt-10">
                            <Link
                                href={route('events')}
                                className="font-primary bg-yellow-400 hover:bg-yellow-300 text-gray-900 px-6 md:px-8 py-3 rounded-full font-bold text-base md:text-lg transition duration-300"
                            >
                                VER EVENTOS
                            </Link>
                        </div>
                    </div>

                    {/* Next Event Info - Fixed at bottom, always visible */}
                    <NextEvent nextEvent={nextEvent} />
                </div>
            </section>

            {/* Additional content will go here when you add more sections */}
        </PublicLayout>
    );
}
