import { now } from '@/utils/timeUtil';
import { Link } from '@inertiajs/react';

import type { Event } from '@/types';

interface Props {
    nextEvent: Event | null;
}

export const NextEvent = ({ nextEvent }: Props) => {
    if (!nextEvent) {
        return (
            <div className="absolute bottom-0 left-0 right-0 bg-gray-900 bg-opacity-95 text-gray-200 text-center font-medium p-4">
                Actualmente no hay eventos programados. ¡Vuelve pronto!
            </div>
        )
    };

    return (
        <div className="absolute bottom-0 left-0 right-0 bg-gray-900 bg-opacity-95 text-white p-4">
            <div className="flex flex-col md:flex-row justify-between items-center max-w-7xl mx-auto">
                <div className="flex flex-col md:flex-row items-center space-x-0 md:space-x-6 space-y-2 md:space-y-0 text-center md:text-left">
                    <span className="font-semibold text-yellow-400 text-sm md:text-base">📅 PRÓXIMO EVENTO</span>
                    <span className="hidden md:block text-gray-400">|</span>
                    <span className="text-white font-medium text-sm md:text-base">{nextEvent.event_type.name}</span>
                    <span className="hidden md:block text-gray-400">|</span>
                    <span className="text-gray-400 font-bold text-sm md:text-base">{nextEvent.name}</span>
                    <span className="hidden md:block text-gray-400">|</span>
                    <span className="text-white font-medium text-sm md:text-base">
                        {nextEvent.event_categories.map((category) => category.name).join(', ')}
                    </span>
                    <span className="hidden md:block text-gray-400">|</span>
                    <span className="text-white text-sm md:text-base first-letter:uppercase">{now(nextEvent.start_date).toDateString()}</span>
                </div>

                <Link
                    href="#"
                    className="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-xl font-medium text-sm md:text-base"
                >
                    Ver evento
                </Link>
            </div>
        </div>

    )
}