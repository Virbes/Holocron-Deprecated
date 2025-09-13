import { Head } from '@inertiajs/react';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Users, Calendar, TrendingUp, Plus } from 'lucide-react';
import { Button } from '@/components/ui/button';

interface User {
    id: number;
    firstname: string;
    lastname: string;
    current_role: string;
}

interface Stats {
    my_events: number;
    total_participants: number;
    upcoming_events: number;
    recent_events: Array<{
        id: number;
        name: string;
        start_date: string;
        event_type: { name: string };
    }>;
}

interface Props {
    stats: Stats;
    user: User;
}

export default function OrganizerDashboard({ stats, user }: Props) {
    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div className="flex items-center space-x-2">
                        <Users className="h-6 w-6 text-blue-600" />
                        <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                            Dashboard de Organizador
                        </h2>
                    </div>
                    <Button>
                        <Plus className="h-4 w-4 mr-2" />
                        Crear Evento
                    </Button>
                </div>
            }
        >
            <Head title="Dashboard Organizador" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    {/* Welcome Message */}
                    <Card className="bg-gradient-to-r from-blue-50 to-indigo-50 border-blue-200">
                        <CardContent className="pt-6">
                            <div className="flex items-center space-x-4">
                                <div className="p-3 bg-blue-100 rounded-full">
                                    <Users className="h-6 w-6 text-blue-600" />
                                </div>
                                <div>
                                    <h3 className="text-lg font-semibold text-gray-900">
                                        ¡Bienvenido, {user.firstname}!
                                    </h3>
                                    <p className="text-gray-600">
                                        Desde aquí puedes gestionar tus eventos y participantes.
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    {/* Stats Cards */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <Card>
                            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                <CardTitle className="text-sm font-medium">Mis Eventos</CardTitle>
                                <Calendar className="h-4 w-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold">{stats.my_events}</div>
                                <p className="text-xs text-muted-foreground">
                                    Eventos que he organizado
                                </p>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                <CardTitle className="text-sm font-medium">Total Participantes</CardTitle>
                                <Users className="h-4 w-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold">{stats.total_participants}</div>
                                <p className="text-xs text-muted-foreground">
                                    Registrados en mis eventos
                                </p>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                <CardTitle className="text-sm font-medium">Eventos Próximos</CardTitle>
                                <TrendingUp className="h-4 w-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold">{stats.upcoming_events}</div>
                                <p className="text-xs text-muted-foreground">
                                    Eventos por realizar
                                </p>
                            </CardContent>
                        </Card>
                    </div>

                    {/* Recent Events */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Eventos Recientes</CardTitle>
                            <CardDescription>
                                Tus últimos eventos creados
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            {stats.recent_events.length > 0 ? (
                                <div className="space-y-4">
                                    {stats.recent_events.map((event) => (
                                        <div key={event.id} className="flex items-center justify-between p-4 border rounded-lg">
                                            <div>
                                                <p className="text-sm font-medium">{event.name}</p>
                                                <div className="flex items-center space-x-2 mt-1">
                                                    <Badge variant="secondary" className="text-xs">
                                                        {event.event_type.name}
                                                    </Badge>
                                                    <span className="text-xs text-muted-foreground">
                                                        {new Date(event.start_date).toLocaleDateString()}
                                                    </span>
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
                                        No tienes eventos aún
                                    </h3>
                                    <p className="text-gray-600 mb-4">
                                        Comienza creando tu primer evento deportivo.
                                    </p>
                                    <Button>
                                        <Plus className="h-4 w-4 mr-2" />
                                        Crear Primer Evento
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
                                Herramientas para gestionar tus eventos
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <a 
                                    href={route('organizer.events.create')}
                                    className="p-4 border rounded-lg hover:bg-gray-50 text-center transition-colors"
                                >
                                    <Plus className="h-6 w-6 mx-auto mb-2 text-green-600" />
                                    <p className="text-sm font-medium">Crear Evento</p>
                                </a>
                                <a 
                                    href={route('organizer.events')}
                                    className="p-4 border rounded-lg hover:bg-gray-50 text-center transition-colors"
                                >
                                    <Calendar className="h-6 w-6 mx-auto mb-2 text-blue-600" />
                                    <p className="text-sm font-medium">Mis Eventos</p>
                                </a>
                                <a 
                                    href={route('organizer.participants')}
                                    className="p-4 border rounded-lg hover:bg-gray-50 text-center transition-colors"
                                >
                                    <Users className="h-6 w-6 mx-auto mb-2 text-purple-600" />
                                    <p className="text-sm font-medium">Participantes</p>
                                </a>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
