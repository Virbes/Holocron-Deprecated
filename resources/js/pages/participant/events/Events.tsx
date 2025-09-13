import { useCallback, useEffect, useState } from 'react';
import { PublicLayout } from '@/layouts/web/public/PublicLayout';
import { router } from '@inertiajs/react';
import { Paginator, Table, Tbody, Td, Th, Thead, Tr } from '@/components/app/datatable';
import { Avatarx, LightBox } from '@/components/app/ui';
import { now } from '@/utils/timeUtil';
import {
    MapPin,
    Calendar,
    Users,
    Star,
    ExternalLink,
    Heart,
    Share2,
    Bookmark,
    Target,
    Award,
    Zap,
    Mountain,
    Bike,
    Medal,
    Flag,
    Search,
    X
} from 'lucide-react';
import type { Event, Paginated } from '@/types';
import { useToggle } from '@/hooks/useToggle';
import { SlideImage } from 'yet-another-react-lightbox';

interface Props {
    events: Paginated<Event>;
}

// Mock data para enriquecer la experiencia
const mockEventData = {
    googleMapsUrl: "https://maps.google.com/?q=",
    registrationUrl: "https://eventbrite.com/",
    socialMedia: {
        facebook: "https://facebook.com/",
        instagram: "https://instagram.com/",
        twitter: "https://twitter.com/"
    },
    sponsors: [
        { name: "Nike", logo: "https://via.placeholder.com/60x30/000000/FFFFFF?text=NIKE" },
        { name: "Adidas", logo: "https://via.placeholder.com/60x30/000000/FFFFFF?text=ADIDAS" },
        { name: "Garmin", logo: "https://via.placeholder.com/60x30/000000/FFFFFF?text=GARMIN" }
    ],
    prizes: [
        { position: 1, prize: "$5,000 + Trofeo", icon: "🥇" },
        { position: 2, prize: "$3,000 + Medalla", icon: "🥈" },
        { position: 3, prize: "$1,000 + Medalla", icon: "🥉" }
    ],
    participants: {
        registered: 156,
        max: 200,
        leaders: [
            { name: "Carlos Rodríguez", time: "1:23:45", category: "Elite" },
            { name: "María González", time: "1:25:12", category: "Elite" },
            { name: "Juan Pérez", time: "1:26:33", category: "Master" }
        ]
    },
    weather: {
        temperature: "22°C",
        condition: "Soleado",
        icon: "☀️"
    },
    elevation: {
        start: "1,200m",
        max: "2,800m",
        total: "+1,600m"
    }
};

const defaultColumns = [
    { width: '', sortable: true, colName: 'image', label: 'IMAGEN' },
    { width: '', sortable: true, colName: 'id', label: 'ID' },
    { width: '', sortable: true, colName: 'event_type', label: 'TIPO DE EVENTO' },
    { width: '', sortable: true, colName: 'name', label: 'NOMBRE' },
    { width: '', sortable: false, colName: 'categories', label: 'CATEGORÍAS' },
    { width: '', sortable: true, colName: 'start_date', label: 'FECHA' },
    { width: '', sortable: false, colName: 'action', label: 'ACCIÓN' },
];

export default function Events({ events }: Props) {
    const [search, setSearch] = useState<string | null>(null);
    const [selectedEvent, setSelectedEvent] = useState<Event | null>(null);

    const [isOpenLightbox, handlerLightbox] = useToggle(false);
    const [images, setImages] = useState<SlideImage[]>([]);

    const handleSelectEvent = (event: Event) => {
        setSelectedEvent(event);
        scrollTo({ top: 0, behavior: 'smooth' });
    }

    const handleSearch = useCallback(() => {
        router.visit(route('events'), {
            data: { search },
            preserveState: true,
            replace: true,
        });
    }, [search]);

    useEffect(() => {
        if (search === null) return;

        const timeoutId = setTimeout(() => {
            handleSearch();
        }, 300);

        return () => clearTimeout(timeoutId);
    }, [search, handleSearch]);

    const getEventTypeIcon = (typeName: string) => {
        switch (typeName.toLowerCase()) {
            case 'carrera': return <Target className="w-4 h-4 text-slate-600" />;
            case 'ciclismo': return <Bike className="w-4 h-4 text-slate-600" />;
            case 'triatlón': return <Zap className="w-4 h-4 text-slate-600" />;
            case 'montaña': return <Mountain className="w-4 h-4 text-slate-600" />;
            case 'aventura': return <Flag className="w-4 h-4 text-slate-600" />;
            default: return <Target className="w-4 h-4 text-slate-600" />;
        }
    };

    const getCategoryIcon = (categoryName: string) => {
        if (categoryName.toLowerCase().includes('elite')) return <Star className="w-4 h-4 text-amber-500" />;
        if (categoryName.toLowerCase().includes('master')) return <Award className="w-4 h-4 text-slate-600" />;
        if (categoryName.toLowerCase().includes('recreativo')) return <Heart className="w-4 h-4 text-rose-400" />;
        return <Medal className="w-4 h-4 text-slate-500" />;
    };

    return (
        <PublicLayout>
            <div className="min-h-screen bg-slate-50 dark:bg-slate-900">
                <div className="container mx-auto px-6 py-8">
                    {/* Header Section */}
                    <div className="text-center mb-12">
                        <h1 className="text-4xl font-bold text-slate-800 dark:text-slate-100 mb-4">
                            Eventos Próximos
                        </h1>
                        <p className="text-lg text-slate-600 dark:text-slate-400">
                            Descubre y participa en las mejores competencias deportivas
                        </p>
                    </div>

                    {/* Search Section */}
                    <div className="mb-8">
                        <div className="relative max-w-2xl mx-auto">
                            <input
                                autoFocus
                                type="text"
                                placeholder="Buscar evento por nombre, ubicación o categoría..."
                                className="w-full p-4 pl-12 border border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-300 focus:border-slate-400 text-lg transition-all duration-200 bg-white dark:bg-slate-800 dark:border-slate-700 dark:text-slate-100"
                                value={search || ''}
                                onChange={(e) => setSearch(e.target.value)}
                            />
                            <div className="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400">
                                <Search className="w-5 h-5" />
                            </div>
                        </div>
                    </div>

                    {events.data.length === 0 && (
                        <div className="text-center text-slate-500 dark:text-slate-400">
                            No se encontraron eventos que coincidan con tu búsqueda.
                        </div>
                    )}

                    {/* Main Content - 2 Columns Layout */}
                    {events.data.length > 0 && (
                        <div className="flex gap-8">
                            {/* Left Column - Events Table (60%) */}
                            <div className="w-3/5">
                                <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-x-auto">
                                    <Table className="w-full">
                                        <Thead>
                                            <Tr className="bg-slate-50 dark:bg-slate-700 border-b border-slate-200 dark:border-slate-600">
                                                {defaultColumns.map((col, index) => (
                                                    <Th
                                                        key={index}
                                                        colName={col.colName}
                                                        sortable={col.sortable}
                                                        className="text-slate-700 dark:text-slate-300 font-medium text-sm py-4 px-4"
                                                    >
                                                        {col.label}
                                                    </Th>
                                                ))}
                                            </Tr>
                                        </Thead>

                                        <Tbody>
                                            {events.data.map((event) => (
                                                <Tr
                                                    key={event.id}
                                                    className={`border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition-all duration-200 ${selectedEvent?.id === event.id
                                                        ? 'bg-slate-100 dark:bg-slate-700/70 border-l-4 border-l-slate-400'
                                                        : ''
                                                        }`}
                                                    onClick={() => handleSelectEvent(event)}
                                                >
                                                    {defaultColumns.map((col) => {
                                                        const value = (() => {
                                                            switch (col.colName) {
                                                                case 'image':
                                                                    return (
                                                                        <div className="flex items-center justify-center p-2">
                                                                            <Avatarx
                                                                                className="rounded-full w-14 h-14 border-2 border-slate-200 dark:border-slate-600 shadow-sm"
                                                                                src={event.image_url || ''}
                                                                                alt={event.name}
                                                                                fallback={event.name || 'H'}
                                                                            />
                                                                        </div>
                                                                    );

                                                                case 'id':
                                                                    return (
                                                                        <span className="px-4 py-4 font-medium text-slate-600 dark:text-slate-400 text-center">
                                                                            #{event.id}
                                                                        </span>
                                                                    );

                                                                case 'event_type':
                                                                    return (
                                                                        <div className="px-4 py-4 flex items-center gap-2">
                                                                            {getEventTypeIcon(event.event_type.name)}
                                                                            <span className="font-medium text-slate-700 dark:text-slate-300">
                                                                                {event.event_type.name}
                                                                            </span>
                                                                        </div>
                                                                    );

                                                                case 'name':
                                                                    return (
                                                                        <span className="px-4 py-4 font-semibold text-slate-800 dark:text-slate-100 text-base">
                                                                            {event.name}
                                                                        </span>
                                                                    );

                                                                case 'categories':
                                                                    return (
                                                                        <div className="px-4 py-4">
                                                                            <div className="flex flex-wrap gap-1">
                                                                                {event.event_categories.map((category, idx) => (
                                                                                    <span
                                                                                        key={idx}
                                                                                        className="inline-flex items-center gap-1 px-2 py-1 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-md text-xs font-medium"
                                                                                    >
                                                                                        {getCategoryIcon(category.name)}
                                                                                        {category.name}
                                                                                    </span>
                                                                                ))}
                                                                            </div>
                                                                        </div>
                                                                    );

                                                                case 'start_date':
                                                                    return (
                                                                        <div className="px-4 py-4 text-center">
                                                                            <div className="flex flex-col items-center">
                                                                                <Calendar className="w-4 h-4 text-slate-500 mb-1" />
                                                                                <span className="font-medium text-slate-700 dark:text-slate-300 text-sm">
                                                                                    {now(event.start_date).format('dd/MM/yyyy')}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    );

                                                                case 'action':
                                                                    return (
                                                                        <div className="px-4 py-4 text-center">
                                                                            <button
                                                                                className="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 text-sm cursor-pointer"
                                                                                onClick={(e) => {
                                                                                    e.stopPropagation();
                                                                                    router.visit(route('event', event.slug));
                                                                                }}
                                                                            >
                                                                                Ver Detalles
                                                                            </button>
                                                                        </div>
                                                                    );

                                                                default:
                                                                    return null;
                                                            }
                                                        })();

                                                        return (
                                                            <Td key={col.colName} className="align-middle px-2">
                                                                {value}
                                                            </Td>
                                                        );
                                                    })}
                                                </Tr>
                                            ))}
                                        </Tbody>
                                    </Table>
                                </div>

                                {/* Pagination */}
                                <div className="flex justify-center mt-6">
                                    <Paginator dataset={events} />
                                </div>
                            </div>

                            {/* Right Column - Event Details (40%) */}
                            <div className="w-2/5">
                                {selectedEvent ? (
                                    <div className="flex flex-col gap-4">
                                        <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                                            {/* Event Header */}
                                            <div className="relative h-48 bg-gradient-to-br from-slate-600 to-slate-700 overflow-hidden">
                                                <div className="absolute inset-0 bg-black bg-opacity-20"></div>
                                                <div className="absolute inset-0 flex items-center justify-center">
                                                    <div className="text-center text-white z-10">
                                                        <h2 className="text-2xl font-bold mb-2">{selectedEvent.name}</h2>
                                                        <p className="text-lg opacity-90">{selectedEvent.event_type.name}</p>
                                                    </div>
                                                </div>
                                                <div className="absolute top-4 right-4 flex gap-2">
                                                    <button className="cursor-pointer p-2 bg-white bg-opacity-20 rounded-lg hover:bg-opacity-30 transition-all duration-200">
                                                        <Heart className="w-4 h-4 text-black" />
                                                    </button>
                                                    <button className="cursor-pointer p-2 bg-white bg-opacity-20 rounded-lg hover:bg-opacity-30 transition-all duration-200">
                                                        <Share2 className="w-4 h-4 text-black" />
                                                    </button>
                                                    <button className="cursor-pointer p-2 bg-red-700 bg-opacity-20 rounded-lg hover:bg-opacity-30 transition-all duration-200" onClick={() => setSelectedEvent(null)}>
                                                        <X className="w-4 h-4 text-white" />
                                                    </button>
                                                </div>
                                            </div>

                                            {/* Event Content */}
                                            <div className="p-6 space-y-6">
                                                {/* Description */}
                                                <div>
                                                    <h3 className="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-3 flex items-center gap-2">
                                                        <Bookmark className="w-4 h-4 text-slate-500" />
                                                        Descripción
                                                    </h3>
                                                    <p className="text-slate-600 dark:text-slate-400 leading-relaxed">
                                                        {selectedEvent.description || `¡Prepárate para una experiencia deportiva inolvidable! ${selectedEvent.name} es un evento que combina desafío, aventura y camaradería. Perfecto para atletas de todos los niveles.`}
                                                    </p>
                                                </div>

                                                {/* Key Information */}
                                                <div className="space-y-4">
                                                    <div className="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                                                        <MapPin className="w-5 h-5 text-slate-500" />
                                                        <div>
                                                            <p className="font-medium text-slate-800 dark:text-slate-100">{selectedEvent.location || 'Centro Deportivo Municipal'}</p>
                                                            <p className="text-sm text-slate-500 dark:text-slate-400">{selectedEvent.state}, {selectedEvent.country}</p>
                                                        </div>
                                                    </div>

                                                    <div className="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                                                        <Calendar className="w-5 h-5 text-slate-500" />
                                                        <div>
                                                            <p className="font-medium text-slate-800 dark:text-slate-100">
                                                                {now(selectedEvent.start_date).toDateString()}
                                                            </p>
                                                            <p className="text-sm text-slate-500 dark:text-slate-400">
                                                                Inicio: {now(selectedEvent.start_date).getHour()}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <div className="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                                                        <Users className="w-5 h-5 text-slate-500" />
                                                        <div className="flex-1">
                                                            <div className="flex items-center justify-between mb-1">
                                                                <span className="font-medium text-slate-800 dark:text-slate-100">
                                                                    {mockEventData.participants.registered} / {mockEventData.participants.max}
                                                                </span>
                                                                <span className="text-sm text-slate-500 dark:text-slate-400">
                                                                    {Math.round((mockEventData.participants.registered / mockEventData.participants.max) * 100)}%
                                                                </span>
                                                            </div>
                                                            <div className="w-full bg-slate-200 dark:bg-slate-600 rounded-full h-2">
                                                                <div
                                                                    className="bg-slate-500 dark:bg-slate-400 h-2 rounded-full transition-all duration-500"
                                                                    style={{ width: `${(mockEventData.participants.registered / mockEventData.participants.max) * 100}%` }}
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {/* Categories */}
                                                <div>
                                                    <h3 className="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-3 flex items-center gap-2">
                                                        <Target className="w-4 h-4 text-slate-500" />
                                                        Categorías
                                                    </h3>
                                                    <div className="space-y-2">
                                                        {selectedEvent.event_categories.map((category, idx) => (
                                                            <div key={idx} className="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                                                                <div className="flex items-center gap-2">
                                                                    {getCategoryIcon(category.name)}
                                                                    <span className="font-medium text-slate-700 dark:text-slate-300">{category.name}</span>
                                                                </div>
                                                                <span className="font-semibold text-slate-600 dark:text-slate-400">
                                                                    {category.distance || Math.floor(Math.random() * 50) + 10}km
                                                                </span>
                                                            </div>
                                                        ))}
                                                    </div>
                                                </div>

                                                {/* Registration CTA */}
                                                <div className="bg-slate-100 dark:bg-slate-700 p-4 rounded-lg text-center">
                                                    <h3 className="text-lg font-semibold text-slate-800 dark:text-slate-100 mb-2">
                                                        ¡Inscríbete Ahora!
                                                    </h3>
                                                    <p className="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                                        Solo quedan {mockEventData.participants.max - mockEventData.participants.registered} cupos disponibles
                                                    </p>
                                                    <button className="cursor-pointer w-full bg-slate-700 hover:bg-slate-800 text-white py-3 px-6 rounded-lg font-semibold transition-all duration-200">
                                                        Inscribirse - $45.000
                                                    </button>
                                                </div>

                                                {/* Quick Actions */}
                                                <div className="flex gap-2">
                                                    <button className="cursor-pointer flex-1 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 py-2 px-4 rounded-lg font-medium transition-all duration-200 flex items-center justify-center gap-2">
                                                        <MapPin className="w-4 h-4" />
                                                        Mapa
                                                    </button>
                                                    <button className="cursor-pointer flex-1 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 py-2 px-4 rounded-lg font-medium transition-all duration-200 flex items-center justify-center gap-2">
                                                        <ExternalLink className="w-4 h-4" />
                                                        Reglamento
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                        <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                                            <img
                                                src={selectedEvent?.image_url || ''}
                                                alt={selectedEvent?.name || ''}
                                                className="w-full h-full object-cover cursor-pointer"
                                                onClick={() => {
                                                    setImages([{ src: selectedEvent?.image_url || '', alt: selectedEvent?.name || '' }])
                                                    handlerLightbox();
                                                }}
                                            />
                                        </div>
                                    </div>

                                ) : (
                                    <div className="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-8 flex items-center justify-center h-96">
                                        <div className="text-center text-slate-500 dark:text-slate-400">
                                            <Target className="w-16 h-16 mx-auto mb-4 opacity-50" />
                                            <h3 className="text-lg font-medium mb-2">Selecciona un evento</h3>
                                            <p className="text-sm">Haz clic en cualquier fila de la tabla para ver los detalles</p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    )}
                </div>
            </div>

            <LightBox images={images} open={isOpenLightbox} handler={handlerLightbox} />
        </PublicLayout>
    );
}
