import { useState, useMemo } from 'react';
import { Head, router } from '@inertiajs/react';
import { AdminLayout } from '@/layouts/web/admin/AdminLayout';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue
} from '@/components/ui/select';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Mail,
    Phone,
    MessageCircle,
    Instagram,
    Facebook,
    MoreVertical,
    Users,
    Calendar,
    CreditCard,
    AlertTriangle,
    CheckCircle,
    XCircle,
    Clock,
    Trophy,
    MapPin,
    Edit,
    ArrowRightLeft,
    Trash2,
    ArrowLeft,
    Search,
    X,
} from 'lucide-react';
import { EventCountdown } from '@/components/events';

import { Event, EventCategory, Participant } from '@/types';
import { Avatarx } from '@/components/app/ui';

interface Props {
    event: Event;
    availableCategories: EventCategory[];
    availableEvents: Event[];
    registrationStatuses: string[];
}

export default function Participants({ event, availableCategories, availableEvents, }: Props) {

    const [selectedParticipant, setSelectedParticipant] = useState<Participant | null>(null);
    const [showCategoryDialog, setShowCategoryDialog] = useState(false);
    const [showTransferDialog, setShowTransferDialog] = useState(false);
    const [selectedCategory, setSelectedCategory] = useState<string>('');
    const [selectedEvent, setSelectedEvent] = useState<string>('');
    const [selectedTargetCategory, setSelectedTargetCategory] = useState<string>('');
    const [searchTerm, setSearchTerm] = useState<string>('');

    const getStatusBadge = (status: string) => {
        switch (status) {
            case 'confirmed':
                return <Badge variant="default" className="bg-green-100 text-green-800">Confirmado</Badge>;
            case 'pending':
                return <Badge variant="secondary" className="bg-yellow-100 text-yellow-800">Pendiente</Badge>;
            case 'cancelled':
                return <Badge variant="destructive">Cancelado</Badge>;
            default:
                return <Badge variant="outline">{status}</Badge>;
        }
    };

    const getPaymentStatus = (participant: Participant) => {
        if (!participant.payment_required) {
            return (
                <Badge variant="secondary" className="bg-blue-100 text-blue-800">
                    <CheckCircle className="w-3 h-3 mr-1" />
                    Gratuito
                </Badge>
            );
        }

        // Mock payment status - in real app, this would come from payment table
        const hasPaid = Math.random() > 0.3; // 70% chance of being paid

        return hasPaid ? (
            <Badge variant="default" className="bg-green-100 text-green-800">
                <CheckCircle className="w-3 h-3 mr-1" />
                Pagado
            </Badge>
        ) : (
            <Badge variant="destructive">
                <XCircle className="w-3 h-3 mr-1" />
                Pendiente Pago
            </Badge>
        );
    };

    const handleCategoryChange = () => {
        if (selectedParticipant && selectedCategory) {
            router.patch(route('admin.event.participant.update-category', {
                event: event.id,
                participant: selectedParticipant.id
            }), {
                category_id: selectedCategory
            }, {
                onSuccess: () => {
                    setShowCategoryDialog(false);
                    setSelectedParticipant(null);
                    setSelectedCategory('');
                }
            });
        }
    };

    const handleTransfer = () => {
        if (selectedParticipant && selectedEvent && selectedTargetCategory) {
            router.patch(route('admin.event.participant.transfer', {
                event: event.id,
                participant: selectedParticipant.id
            }), {
                target_event_id: selectedEvent,
                target_category_id: selectedTargetCategory
            }, {
                onSuccess: () => {
                    setShowTransferDialog(false);
                    setSelectedParticipant(null);
                    setSelectedEvent('');
                    setSelectedTargetCategory('');
                }
            });
        }
    };

    const handleCancelParticipation = (participant: Participant) => {
        router.patch(route('admin.event.participant.cancel', {
            event: event.id,
            participant: participant.id
        }));
    };

    const handleDeleteParticipant = (participant: Participant) => {
        router.delete(route('admin.event.participant.delete', {
            event: event.id,
            participant: participant.id
        }));
    };

    const openCategoryDialog = (participant: Participant) => {
        setSelectedParticipant(participant);
        setSelectedCategory(participant.category_id.toString());
        setShowCategoryDialog(true);
    };

    const openTransferDialog = (participant: Participant) => {
        setSelectedParticipant(participant);
        setSelectedEvent('');
        setSelectedTargetCategory('');
        setShowTransferDialog(true);
    };

    // Filtrado local de participantes
    const filteredParticipants = useMemo(() => {
        if (!searchTerm.trim()) {
            return event.participants;
        }

        const term = searchTerm.toLowerCase().trim();
        
        return event.participants.filter((participant) => {
            const fullName = `${participant.firstname} ${participant.lastname}`.toLowerCase();
            const email = participant.email?.toLowerCase() || '';
            const phone = participant.phone?.toLowerCase() || '';
            const city = participant.city?.toLowerCase() || '';
            const state = participant.state?.toLowerCase() || '';
            const registrationStatus = participant.registration_status?.toLowerCase() || '';

            return (
                fullName.includes(term) ||
                participant.firstname?.toLowerCase().includes(term) ||
                participant.lastname?.toLowerCase().includes(term) ||
                email.includes(term) ||
                phone.includes(term) ||
                city.includes(term) ||
                state.includes(term) ||
                registrationStatus.includes(term)
            );
        });
    }, [event.participants, searchTerm]);

    const clearSearch = () => {
        setSearchTerm('');
    };

    return (
        <AdminLayout>
            <Head title={event.name} />

            <div className="min-h-screen">
                {/* Hero Section */}
                <div className="relative h-[25rem] overflow-hidden">
                    {/* Botón Volver posicionado dentro del hero */}
                    <div className="absolute top-8 left-8 z-30">
                        <Button
                            variant="outline"
                            className="bg-transparent backdrop-blur-sm text-gray-50 hover:text-gray-100 hover:bg-white/10 hover:shadow-lg font-semibold px-6 py-3 cursor-pointer shadow-lg transition-all duration-200 border-white/30"
                            onClick={() => router.visit('/admin/events')}
                        >
                            <ArrowLeft className="w-5 h-5 mr-2" />
                            Volver a Eventos
                        </Button>
                    </div>

                    <div className="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-purple-900/80 z-10" />
                    <img
                        src={event.image_url || event.image || '/images/events/route.png'}
                        alt={event.name}
                        className="w-full h-full object-cover"
                    />
                    <div className="absolute inset-0 z-20 flex items-center justify-center">
                        <div className="text-center text-white">
                            <Badge variant="secondary" className="mb-4 bg-white/20 text-white border-white/30">
                                <Users className="w-4 h-4 mr-2" />
                                Gestión de Participantes
                            </Badge>
                            <h1 className="text-4xl md:text-6xl font-bold mb-4">{event.name}</h1>
                            <p className="text-xl md:text-2xl text-blue-100 max-w-3xl mx-auto">
                                Gestiona y administra todos los participantes registrados
                            </p>

                            {/* Countdown elegante */}
                            <EventCountdown eventDate={event.start_date} variant="hero" />

                            {/* Participant count */}
                            <div className="flex items-center justify-center space-x-4 mt-6">
                                <div className="bg-white/20 backdrop-blur-sm rounded-lg px-6 py-3">
                                    <div className="flex items-center space-x-2">
                                        <Users className="w-6 h-6" />
                                        <span className="text-2xl font-bold">{event.participants.length}</span>
                                        <span className="text-lg">participantes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="container mx-auto px-6 py-8">
                    <div className="space-y-6">

                        {/* Stats Cards */}
                        <div className="grid gap-4 md:grid-cols-4">
                            <Card>
                                <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                    <CardTitle className="text-sm font-medium">Confirmados</CardTitle>
                                    <CheckCircle className="h-4 w-4 text-green-600" />
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold">
                                        {filteredParticipants.filter(p => p.registration_status === 'confirmed').length}
                                    </div>
                                </CardContent>
                            </Card>
                            <Card>
                                <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                    <CardTitle className="text-sm font-medium">Pendientes</CardTitle>
                                    <Clock className="h-4 w-4 text-yellow-600" />
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold">
                                        {filteredParticipants.filter(p => p.registration_status === 'pending').length}
                                    </div>
                                </CardContent>
                            </Card>
                            <Card>
                                <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                    <CardTitle className="text-sm font-medium">Cancelados</CardTitle>
                                    <XCircle className="h-4 w-4 text-red-600" />
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold">
                                        {filteredParticipants.filter(p => p.registration_status === 'cancelled').length}
                                    </div>
                                </CardContent>
                            </Card>
                            <Card>
                                <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                    <CardTitle className="text-sm font-medium">Pagados</CardTitle>
                                    <CreditCard className="h-4 w-4 text-blue-600" />
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold">
                                        {filteredParticipants.filter(p => !p.payment_required || Math.random() > 0.3).length}
                                    </div>
                                </CardContent>
                            </Card>
                        </div>

                        {/* Search Bar */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Buscar Participantes</CardTitle>
                                <CardDescription>
                                    Busca por nombre, apellido, email, teléfono, ciudad, estado o estado de registro
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div className="relative">
                                    <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-muted-foreground h-4 w-4" />
                                    <Input
                                        type="text"
                                        placeholder="Buscar participantes..."
                                        value={searchTerm}
                                        onChange={(e) => setSearchTerm(e.target.value)}
                                        className="pl-10 pr-10"
                                    />
                                    {searchTerm && (
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onClick={clearSearch}
                                            className="absolute right-1 top-1/2 transform -translate-y-1/2 h-8 w-8 p-0"
                                        >
                                            <X className="h-4 w-4" />
                                        </Button>
                                    )}
                                </div>
                                {searchTerm && (
                                    <div className="mt-2 text-sm text-muted-foreground">
                                        Mostrando {filteredParticipants.length} de {event.participants.length} participantes
                                    </div>
                                )}
                            </CardContent>
                        </Card>

                        {/* Participants List */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Lista de Participantes</CardTitle>
                                <CardDescription>
                                    Gestiona todos los participantes registrados en este evento
                                    {searchTerm && ` (filtrados por: "${searchTerm}")`}
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                {filteredParticipants.length === 0 ? (
                                    <div className="text-center py-8">
                                        <Users className="h-12 w-12 text-muted-foreground mx-auto mb-4" />
                                        <h3 className="text-lg font-semibold mb-2">
                                            {searchTerm ? 'No se encontraron participantes' : 'No hay participantes registrados'}
                                        </h3>
                                        <p className="text-muted-foreground">
                                            {searchTerm 
                                                ? `No se encontraron participantes que coincidan con "${searchTerm}"`
                                                : 'Este evento aún no tiene participantes registrados'
                                            }
                                        </p>
                                        {searchTerm && (
                                            <Button 
                                                variant="outline" 
                                                onClick={clearSearch}
                                                className="mt-4"
                                            >
                                                <X className="h-4 w-4 mr-2" />
                                                Limpiar búsqueda
                                            </Button>
                                        )}
                                    </div>
                                ) : (
                                    <div className="space-y-4">
                                        {filteredParticipants.map((participant) => (
                                        <div
                                            key={participant.id}
                                            className="flex items-center space-x-4 rounded-lg border p-4 hover:bg-muted/50"
                                        >
                                            {/* Avatar */}
                                            <Avatarx
                                                className="rounded-full aspect-square !w-14 !h-14 border-2 border-slate-200 dark:border-slate-600 shadow-sm"
                                                src={participant.photo_url || ''}
                                                alt={participant.firstname}
                                                fallback={participant.firstname || 'H'}
                                            />

                                            {/* Participant Info */}
                                            <div className="flex-1 space-y-1">
                                                <div className="flex items-center space-x-2">
                                                    <h3 className="font-semibold">
                                                        {participant.firstname} {participant.lastname}
                                                    </h3>
                                                    {getStatusBadge(participant.registration_status)}
                                                    {getPaymentStatus(participant)}
                                                </div>
                                                <div className="flex items-center space-x-4 text-sm text-muted-foreground">
                                                    <div className="flex items-center space-x-1">
                                                        <Mail className="h-3 w-3" />
                                                        <span>{participant.email}</span>
                                                    </div>
                                                    {participant.phone && (
                                                        <div className="flex items-center space-x-1">
                                                            <Phone className="h-3 w-3" />
                                                            <span>{participant.phone}</span>
                                                        </div>
                                                    )}
                                                    <div className="flex items-center space-x-1">
                                                        <Calendar className="h-3 w-3" />
                                                        <span>
                                                            Registrado: {new Date(participant.registration_date).toLocaleDateString()}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div className="flex items-center space-x-2">
                                                    <Badge variant="outline">
                                                        <Trophy className="h-3 w-3 mr-1" />
                                                        {/* {participant.category.name} ({participant.category.distance}km) */}
                                                    </Badge>
                                                    {participant.city && (
                                                        <Badge variant="outline">
                                                            <MapPin className="h-3 w-3 mr-1" />
                                                            {participant.city}, {participant.state}
                                                        </Badge>
                                                    )}
                                                </div>
                                            </div>

                                            {/* Contact Actions */}
                                            <div className="flex items-center space-x-2">
                                                <Button variant="outline" size="sm" title="Enviar Email">
                                                    <Mail className="h-4 w-4" />
                                                </Button>
                                                <Button variant="outline" size="sm" title="WhatsApp">
                                                    <MessageCircle className="h-4 w-4" />
                                                </Button>
                                                <Button variant="outline" size="sm" title="Llamar">
                                                    <Phone className="h-4 w-4" />
                                                </Button>
                                                <Button variant="outline" size="sm" title="Instagram">
                                                    <Instagram className="h-4 w-4" />
                                                </Button>
                                                <Button variant="outline" size="sm" title="Facebook">
                                                    <Facebook className="h-4 w-4" />
                                                </Button>
                                            </div>

                                            {/* Actions Menu */}
                                            <DropdownMenu>
                                                <DropdownMenuTrigger asChild>
                                                    <Button variant="ghost" size="sm">
                                                        <MoreVertical className="h-4 w-4" />
                                                    </Button>
                                                </DropdownMenuTrigger>
                                                <DropdownMenuContent align="end">
                                                    <DropdownMenuLabel>Acciones</DropdownMenuLabel>
                                                    <DropdownMenuSeparator />
                                                    <DropdownMenuItem onClick={() => openCategoryDialog(participant)}>
                                                        <Edit className="h-4 w-4 mr-2" />
                                                        Cambiar Categoría
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem onClick={() => openTransferDialog(participant)}>
                                                        <ArrowRightLeft className="h-4 w-4 mr-2" />
                                                        Transferir a Otra Carrera
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem
                                                        onClick={() => handleCancelParticipation(participant)}
                                                        className="text-yellow-600"
                                                    >
                                                        <AlertTriangle className="h-4 w-4 mr-2" />
                                                        Cancelar Participación
                                                    </DropdownMenuItem>
                                                    <DropdownMenuItem
                                                        onClick={() => handleDeleteParticipant(participant)}
                                                        className="text-red-600"
                                                    >
                                                        <Trash2 className="h-4 w-4 mr-2" />
                                                        Eliminar Participante
                                                    </DropdownMenuItem>
                                                </DropdownMenuContent>
                                            </DropdownMenu>
                                        </div>
                                        ))}
                                    </div>
                                )}
                            </CardContent>
                        </Card>

                        {/* Category Change Dialog */}
                        <AlertDialog open={showCategoryDialog} onOpenChange={setShowCategoryDialog}>
                            <AlertDialogContent>
                                <AlertDialogHeader>
                                    <AlertDialogTitle>Cambiar Categoría</AlertDialogTitle>
                                    <AlertDialogDescription>
                                        Selecciona la nueva categoría para {selectedParticipant?.firstname} {selectedParticipant?.lastname}
                                    </AlertDialogDescription>
                                </AlertDialogHeader>
                                <div className="py-4">
                                    <Select value={selectedCategory} onValueChange={setSelectedCategory}>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Selecciona una categoría" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {availableCategories.map((category) => (
                                                <SelectItem key={category.id} value={category.id.toString()}>
                                                    {category.name} ({category.distance}km)
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                                <AlertDialogFooter>
                                    <AlertDialogCancel>Cancelar</AlertDialogCancel>
                                    <AlertDialogAction onClick={handleCategoryChange}>
                                        Cambiar Categoría
                                    </AlertDialogAction>
                                </AlertDialogFooter>
                            </AlertDialogContent>
                        </AlertDialog>

                        {/* Transfer Dialog */}
                        <AlertDialog open={showTransferDialog} onOpenChange={setShowTransferDialog}>
                            <AlertDialogContent>
                                <AlertDialogHeader>
                                    <AlertDialogTitle>Transferir Participante</AlertDialogTitle>
                                    <AlertDialogDescription>
                                        Transfiere a {selectedParticipant?.firstname} {selectedParticipant?.lastname} a otra carrera
                                    </AlertDialogDescription>
                                </AlertDialogHeader>
                                <div className="space-y-4 py-4">
                                    <div>
                                        <label className="text-sm font-medium">Carrera de Destino</label>
                                        <Select value={selectedEvent} onValueChange={setSelectedEvent}>
                                            <SelectTrigger>
                                                <SelectValue placeholder="Selecciona una carrera" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {availableEvents.map((event) => (
                                                    <SelectItem key={event.id} value={event.id.toString()}>
                                                        {event.name} - {new Date(event.start_date).toLocaleDateString()}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    {selectedEvent && (
                                        <div>
                                            <label className="text-sm font-medium">Categoría en la Nueva Carrera</label>
                                            <Select value={selectedTargetCategory} onValueChange={setSelectedTargetCategory}>
                                                <SelectTrigger>
                                                    <SelectValue placeholder="Selecciona una categoría" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {availableEvents
                                                        .find(e => e.id.toString() === selectedEvent)
                                                        ?.event_categories.map((category) => (
                                                            <SelectItem key={category.id} value={category.id.toString()}>
                                                                {category.name} ({category.distance}km)
                                                            </SelectItem>
                                                        ))}
                                                </SelectContent>
                                            </Select>
                                        </div>
                                    )}
                                </div>
                                <AlertDialogFooter>
                                    <AlertDialogCancel>Cancelar</AlertDialogCancel>
                                    <AlertDialogAction
                                        onClick={handleTransfer}
                                        disabled={!selectedEvent || !selectedTargetCategory}
                                    >
                                        Transferir Participante
                                    </AlertDialogAction>
                                </AlertDialogFooter>
                            </AlertDialogContent>
                        </AlertDialog>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
