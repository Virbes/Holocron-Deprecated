import { router } from '@inertiajs/react';
import { useCallback, useEffect, useState } from 'react';
import { PublicLayout } from '@/layouts/public/PublicLayout';
import { SlideImage } from 'yet-another-react-lightbox';
import { truncateText, jFormatDate } from '@/utils';
import { format } from 'date-fns';
import { Badge } from "@/components/ui/badge"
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

import { useToggle } from '@/hooks/useToggle';
import { mockEventData } from '@/data/mock/events';
import { Avatarx, LightBox } from '@/components/app/ui';
import { Paginator, PublicTable, PublicTbody, PublicTd, PublicThead, PublicTr } from '@/components/app/datatable';

import type { Event, Paginated } from '@/types';
import { Button } from '@/components/app/ui';

interface Props {
    events: Paginated<Event>;
}

/** Columnas en partes de 12 (como w-1/12). Deben sumar 12 para ocupar el 100%. */
const defaultColumns = [
    { width: 1, colName: 'image', label: 'IMAGEN' },
    { width: 1, colName: 'id', label: 'ID' },
    { width: 2, colName: 'event_type', label: 'TIPO DE EVENTO' },
    { width: 2, colName: 'name', label: 'NOMBRE', className: '' },
    { width: 1, colName: 'categories', label: 'CATEGORÍAS' },
    { width: 1, colName: 'start_date', label: 'FECHA' },
    { width: 1, colName: 'action', label: 'ACCIÓN' },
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
            <div className="min-h-screen grid grid-cols-12">
                {/* Sección 1 — Lista de eventos (6/12) */}
                <section className="col-span-8 flex flex-col overflow-auto">
                    <div className="p-6 md:p-8">
                        <div className="text-center mb-6">
                            <h1 className="text-4xl font-bold text-slate-800 mb-4">
                                Eventos Próximos
                            </h1>
                            <p className="text-lg text-slate-600">
                                Descubre y participa en las mejores competencias deportivas
                            </p>
                        </div>

                        <div className="mb-8">
                            <div className="relative w-full">
                                <input
                                    autoFocus
                                    type="text"
                                    placeholder="Buscar evento por nombre, ubicación o categoría..."
                                    className="w-full p-4 pl-12 border border-slate-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-300 focus:border-slate-400 text-lg transition-all duration-200 bg-white"
                                    value={search || ''}
                                    onChange={(e) => setSearch(e.target.value)}
                                />
                                <div className="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400">
                                    <Search className="w-5 h-5" />
                                </div>
                            </div>
                        </div>

                        {events.data.length === 0 ? (
                            <div className="text-center text-slate-500 py-12">
                                No se encontraron eventos que coincidan con tu búsqueda.
                            </div>
                        ) : (
                            <>
                                <PublicTable columns={defaultColumns} className="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto p-0">
                                    <PublicThead className="bg-slate-50 border-b border-slate-200" />

                                    <PublicTbody>
                                        {events.data.map((event) => (
                                            <PublicTr
                                                key={event.id}
                                                className={`cursor-pointer transition-all duration-200 ${selectedEvent?.id === event.id
                                                    ? 'bg-slate-200 border-l-4 border-l-slate-400'
                                                    : ''
                                                    }`}
                                                onClick={() => handleSelectEvent(event)}
                                            >
                                                {defaultColumns.map((col) => {
                                                    const value = (() => {
                                                        switch (col.colName) {
                                                            case 'image': return (
                                                                <div className="flex flex-col gap-1 items-center justify-center">
                                                                    <Avatarx
                                                                        className="rounded-full w-14 h-14 border-2 border-slate-200 shadow-sm"
                                                                        src={event.image_url || ''}
                                                                        alt={event.name}
                                                                        fallback={event.name || 'H'}
                                                                        lightbox={false}
                                                                    />
                                                                    {!event.price && (
                                                                        <Badge variant="default" className="bg-[#155DFC] text-[10px]">
                                                                            ¡Gratis!
                                                                        </Badge>
                                                                    )}
                                                                </div>
                                                            )

                                                            case 'id': return (
                                                                <span className="font-medium text-slate-600">
                                                                    #{event.id}
                                                                </span>
                                                            )

                                                            case 'event_type': return (
                                                                <div className="flex items-center gap-2">
                                                                    {getEventTypeIcon(event.event_type.name)}
                                                                    <span className="font-medium text-slate-700">
                                                                        {event.event_type.name}
                                                                    </span>
                                                                </div>
                                                            )

                                                            case 'name': return (
                                                                <div className="font-semibold text-slate-800 text-base text-left w-full">
                                                                    {truncateText(event.name, 60)}
                                                                </div>
                                                            )

                                                            case 'categories': return (
                                                                <div className="flex flex-wrap gap-1 justify-center">
                                                                    {event.event_categories.map((category, idx) => (
                                                                        <span
                                                                            key={idx}
                                                                            className="inline-flex items-center gap-1 px-2 py-1 bg-slate-100 text-slate-700 rounded-md text-xs font-medium"
                                                                        >
                                                                            {getCategoryIcon(category.name)}
                                                                            {category.name}
                                                                        </span>
                                                                    ))}
                                                                </div>
                                                            )

                                                            case 'start_date': return (
                                                                <div className="flex flex-col items-center">
                                                                    <Calendar className="w-4 h-4 text-slate-500 mb-1" />
                                                                    <span className="font-medium text-slate-700 text-sm">
                                                                        {jFormatDate(event.start_date)}
                                                                    </span>
                                                                </div>
                                                            )

                                                            case 'action': return (
                                                                <Button
                                                                    type="button"
                                                                    onClick={(e) => {
                                                                        e.stopPropagation();
                                                                        router.visit(route('event', event.slug));
                                                                    }}
                                                                >
                                                                    Ver Detalles
                                                                </Button>
                                                            )

                                                            default:
                                                                return null;
                                                        }
                                                    })();

                                                    return <PublicTd key={col.colName} column={col}>{value}</PublicTd>;
                                                })}
                                            </PublicTr>
                                        ))}
                                    </PublicTbody>
                                </PublicTable>
                                <Paginator dataset={events} />
                            </>
                        )}
                    </div>
                </section>

                {/* Sección 2 — Detalle / placeholder (6/12, sin margen ni padding) */}
                <section className="col-span-4 m-0 p-0 min-h-[calc(100vh-4rem)] overflow-auto bg-white">
                    {selectedEvent ? (
                        <div className="flex flex-col h-full">
                            <div className="relative h-48 bg-gradient-to-br from-slate-600 to-slate-700 overflow-hidden shrink-0">
                                <div className="absolute inset-0 bg-black/20" />
                                <div className="absolute inset-0 flex items-center justify-center">
                                    <div className="text-center text-white z-10">
                                        <h2 className="text-2xl font-bold mb-2">{selectedEvent.name}</h2>
                                        <p className="text-lg opacity-90">{selectedEvent.event_type.name}</p>
                                    </div>
                                </div>
                                <div className="absolute top-4 right-4 flex gap-2">
                                    <button type="button" className="cursor-pointer p-2 bg-white/20 rounded-lg hover:bg-white/30 transition-all duration-200">
                                        <Heart className="w-4 h-4 text-black" />
                                    </button>
                                    <button type="button" className="cursor-pointer p-2 bg-white/20 rounded-lg hover:bg-white/30 transition-all duration-200">
                                        <Share2 className="w-4 h-4 text-black" />
                                    </button>
                                    <button type="button" className="cursor-pointer p-2 bg-red-700/20 rounded-lg hover:bg-red-700/30 transition-all duration-200" onClick={() => setSelectedEvent(null)}>
                                        <X className="w-4 h-4 text-white" />
                                    </button>
                                </div>
                            </div>

                            <div className="p-6 space-y-6 overflow-auto flex-1">
                                <div>
                                    <h3 className="text-lg font-semibold text-slate-800 mb-3 flex items-center gap-2">
                                        <Bookmark className="w-4 h-4 text-slate-500" />
                                        Descripción
                                    </h3>
                                    <p className="text-slate-600 leading-relaxed">
                                        {selectedEvent.description || `¡Prepárate para una experiencia deportiva inolvidable! ${selectedEvent.name} es un evento que combina desafío, aventura y camaradería. Perfecto para atletas de todos los niveles.`}
                                    </p>
                                </div>

                                <div className="space-y-4">
                                    <div className="flex items-center gap-3 p-3 bg-slate-50/50 rounded-lg">
                                        <MapPin className="w-5 h-5 text-slate-500 shrink-0" />
                                        <div>
                                            <p className="font-medium text-slate-800">{selectedEvent.location || 'Centro Deportivo Municipal'}</p>
                                            <p className="text-sm text-slate-500">{selectedEvent.state}, {selectedEvent.country}</p>
                                        </div>
                                    </div>

                                    <div className="flex items-center gap-3 p-3 bg-slate-50/50 rounded-lg">
                                        <Calendar className="w-5 h-5 text-slate-500 shrink-0" />
                                        <div>
                                            <p className="font-medium text-slate-800">
                                                {jFormatDate(selectedEvent.start_date)}
                                            </p>
                                            <p className="text-sm text-slate-500">
                                                Inicio: {format(selectedEvent.start_date, 'h:mm a')}
                                            </p>
                                            {selectedEvent.end_date && (
                                                <p className="text-sm text-slate-500">
                                                    Fin: {format(selectedEvent.end_date, 'h:mm a')}
                                                </p>
                                            )}
                                        </div>
                                    </div>

                                    <div className="flex items-center gap-3 p-3 bg-slate-50/50 rounded-lg">
                                        <Users className="w-5 h-5 text-slate-500 shrink-0" />
                                        <div className="flex-1 min-w-0">
                                            <div className="flex items-center justify-between mb-1">
                                                <span className="font-medium text-slate-800">
                                                    {mockEventData.participants.registered} / {mockEventData.participants.max}
                                                </span>
                                                <span className="text-sm text-slate-500">
                                                    {Math.round((mockEventData.participants.registered / mockEventData.participants.max) * 100)}%
                                                </span>
                                            </div>
                                            <div className="w-full bg-slate-200 rounded-full h-2">
                                                <div
                                                    className="bg-slate-500 h-2 rounded-full transition-all duration-500"
                                                    style={{ width: `${(mockEventData.participants.registered / mockEventData.participants.max) * 100}%` }}
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h3 className="text-lg font-semibold text-slate-800 mb-3 flex items-center gap-2">
                                        <Target className="w-4 h-4 text-slate-500" />
                                        Categorías
                                    </h3>
                                    <div className="space-y-2">
                                        {selectedEvent.event_categories.map((category, idx) => (
                                            <div key={idx} className="flex items-center justify-between p-3 bg-slate-50/50 rounded-lg">
                                                <div className="flex items-center gap-2">
                                                    {getCategoryIcon(category.name)}
                                                    <span className="font-medium text-slate-700">{category.name}</span>
                                                </div>
                                                <span className="font-semibold text-slate-600">
                                                    {category.distance || Math.floor(Math.random() * 50) + 10}km
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                <div className="bg-slate-100 p-4 rounded-lg text-center">
                                    <h3 className="text-lg font-semibold text-slate-800 mb-2">
                                        ¡Inscríbete Ahora!
                                    </h3>
                                    <p className="text-sm text-slate-600 mb-4">
                                        Solo quedan {mockEventData.participants.max - mockEventData.participants.registered} cupos disponibles
                                    </p>
                                    <button type="button" className="cursor-pointer w-full bg-slate-700 hover:bg-slate-800 text-white py-3 px-6 rounded-lg font-semibold transition-all duration-200">
                                        Inscribirse ahora <span className="px-2">-</span> {selectedEvent.price ? `$${selectedEvent.price}` : '¡Gratis!'}
                                    </button>
                                </div>

                                <div className="flex gap-2">
                                    <button type="button" className="cursor-pointer flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 px-4 rounded-lg font-medium transition-all duration-200 flex items-center justify-center gap-2">
                                        <MapPin className="w-4 h-4" />
                                        Mapa
                                    </button>
                                    <button type="button" className="cursor-pointer flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 px-4 rounded-lg font-medium transition-all duration-200 flex items-center justify-center gap-2">
                                        <ExternalLink className="w-4 h-4" />
                                        Reglamento
                                    </button>
                                </div>

                                <div className="overflow-hidden rounded-lg">
                                    <img
                                        src={selectedEvent.image_url || ''}
                                        alt={selectedEvent.name || ''}
                                        className="w-full h-auto object-cover cursor-pointer"
                                        onClick={() => {
                                            setImages([{ src: selectedEvent.image_url || '', alt: selectedEvent.name || '' }]);
                                            handlerLightbox();
                                        }}
                                    />
                                </div>
                            </div>
                        </div>
                    ) : (
                        <div className="h-full flex items-start justify-center p-8">
                            <div className="text-center text-slate-500 mt-[40%]">
                                <Target className="w-16 h-16 mx-auto mb-4 opacity-50" />
                                <h3 className="text-lg font-medium mb-2">Selecciona un evento</h3>
                                <p className="text-sm">Haz clic en cualquier fila de la tabla para ver los detalles</p>
                            </div>
                        </div>
                    )}
                </section>
            </div>

            <LightBox images={images} open={isOpenLightbox} handler={handlerLightbox} />
        </PublicLayout>
    );
}
