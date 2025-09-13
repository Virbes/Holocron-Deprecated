import { Head } from '@inertiajs/react';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Calendar, Trophy, User, Search, Clock, MapPin } from 'lucide-react';

interface User {
    id: number;
    firstname: string;
    lastname: string;
    current_role: string;
}

interface Stats {
    my_registrations: number;
    upcoming_events: number;
    completed_events: number;
}

interface Registration {
    id: number;
    registration_date: string;
    registration_status: string;
    event: {
        id: number;
        name: string;
        start_date: string;
        event_type: { name: string };
    };
    category: {
        name: string;
    } | null;
}

interface Props {
    stats: Stats;
    recentRegistrations: Registration[];
    user: User;
}

export default function ParticipantDashboard({ stats, recentRegistrations, user }: Props) {
    const getStatusColor = (status: string) => {
        switch (status) {
            case 'confirmed': return 'bg-green-100 text-green-800';
            case 'pending': return 'bg-yellow-100 text-yellow-800';
            case 'cancelled': return 'bg-red-100 text-red-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    };

    const getStatusText = (status: string) => {
        switch (status) {
            case 'confirmed': return 'Confirmado';
            case 'pending': return 'Pendiente';
            case 'cancelled': return 'Cancelado';
            default: return status;
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div className="flex items-center space-x-2">
                        <User className="h-6 w-6 text-green-600" />
                        <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                            Dashboard de Participante
                        </h2>
                    </div>
                    <Button>
                        <Search className="h-4 w-4 mr-2" />
                        Buscar Eventos
                    </Button>
                </div>
            }
        >
            <Head title="Dashboard Participante" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    {/* Welcome Message */}
                    <Card className="bg-gradient-to-r from-green-50 to-emerald-50 border-green-200">
                        <CardContent className="pt-6">
                            <div className="flex items-center space-x-4">
                                <div className="p-3 bg-green-100 rounded-full">
                                    <Trophy className="h-6 w-6 text-green-600" />
                                </div>
                                <div>
                                    <h3 className="text-lg font-semibold text-gray-900">
                                        ¡Bienvenido, {user.firstname}!
                                    </h3>
                                    <p className="text-gray-600">
                                        Descubre eventos deportivos y participa en increíbles experiencias.
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    {/* Stats Cards */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <Card>
                            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                <CardTitle className="text-sm font-medium">Mis Inscripciones</CardTitle>
                                <Calendar className="h-4 w-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold">{stats.my_registrations}</div>
                                <p className="text-xs text-muted-foreground">
                                    Total de eventos registrados
                                </p>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                <CardTitle className="text-sm font-medium">Eventos Próximos</CardTitle>
                                <Clock className="h-4 w-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold">{stats.upcoming_events}</div>
                                <p className="text-xs text-muted-foreground">
                                    Eventos por realizar
                                </p>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                <CardTitle className="text-sm font-medium">Eventos Completados</CardTitle>
                                <Trophy className="h-4 w-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold">{stats.completed_events}</div>
                                <p className="text-xs text-muted-foreground">
                                    Eventos finalizados
                                </p>
                            </CardContent>
                        </Card>
                    </div>

                    {/* Recent Registrations */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Mis Últimas Inscripciones</CardTitle>
                            <CardDescription>
                                Eventos en los que te has registrado recientemente
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            {recentRegistrations.length > 0 ? (
                                <div className="space-y-4">
                                    {recentRegistrations.map((registration) => (
                                        <div key={registration.id} className="flex items-center justify-between p-4 border rounded-lg">
                                            <div className="flex-1">
                                                <div className="flex items-center space-x-2 mb-1">
                                                    <p className="text-sm font-medium">{registration.event.name}</p>
                                                    <Badge 
                                                        className={`text-xs ${getStatusColor(registration.registration_status)}`}
                                                    >
                                                        {getStatusText(registration.registration_status)}
                                                    </Badge>
                                                </div>
                                                <div className="flex items-center space-x-4 text-xs text-muted-foreground">
                                                    <div className="flex items-center space-x-1">
                                                        <Badge variant="outline" className="text-xs">
                                                            {registration.event.event_type.name}
                                                        </Badge>
                                                        {registration.category && (
                                                            <Badge variant="outline" className="text-xs">
                                                                {registration.category.name}
                                                            </Badge>
                                                        )}
                                                    </div>
                                                    <div className="flex items-center space-x-1">
                                                        <MapPin className="h-3 w-3" />
                                                        <span>{new Date(registration.event.start_date).toLocaleDateString()}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <Button variant="outline" size="sm">
                                                Ver Detalles
                                            </Button>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <div className="text-center py-8">
                                    <Calendar className="h-12 w-12 mx-auto text-gray-300 mb-4" />
                                    <h3 className="text-lg font-medium text-gray-900 mb-2">
                                        No tienes inscripciones aún
                                    </h3>
                                    <p className="text-gray-600 mb-4">
                                        Explora los eventos disponibles y regístrate en el que más te guste.
                                    </p>
                                    <Button>
                                        <Search className="h-4 w-4 mr-2" />
                                        Buscar Eventos
                                    </Button>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    {/* Quick Actions */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Acciones Rápidas</CardTitle>
                            <CardDescription>
                                Herramientas para gestionar tu participación
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <a 
                                    href={route('participant.events')}
                                    className="p-4 border rounded-lg hover:bg-gray-50 text-center transition-colors"
                                >
                                    <Search className="h-6 w-6 mx-auto mb-2 text-blue-600" />
                                    <p className="text-sm font-medium">Buscar Eventos</p>
                                </a>
                                <a 
                                    href={route('participant.registrations')}
                                    className="p-4 border rounded-lg hover:bg-gray-50 text-center transition-colors"
                                >
                                    <Calendar className="h-6 w-6 mx-auto mb-2 text-green-600" />
                                    <p className="text-sm font-medium">Mis Inscripciones</p>
                                </a>
                                <a 
                                    href={route('participant.profile')}
                                    className="p-4 border rounded-lg hover:bg-gray-50 text-center transition-colors"
                                >
                                    <User className="h-6 w-6 mx-auto mb-2 text-purple-600" />
                                    <p className="text-sm font-medium">Mi Perfil</p>
                                </a>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
