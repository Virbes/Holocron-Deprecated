import { Link } from '@inertiajs/react';
import { Mail, AlertTriangle } from 'lucide-react';

import { Button } from '@/components/ui/button';
import { H1, Paragraph, Span } from '@/components/app/ui/Typography';
import AuthWrapper from './wrapper/AuthWrapper';

export default function VerificationNotice() {
    return (
        <AuthWrapper>
            <div className="card-register w-full max-w-md p-8 rounded-lg mt-4 mb-4">
                <div className="text-center mb-8">
                    <div className="flex flex-col items-center justify-center gap-4">
                        <div className="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <AlertTriangle className="w-8 h-8 text-blue-600" />
                        </div>
                        <H1 className="text-2xl font-bold text-gray-900">Verificación requerida</H1>
                    </div>
                    <Span className="text-sm mt-2">Confirma tu correo electrónico</Span>
                </div>

                <div className="space-y-6">
                    <div className="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div className="flex items-start space-x-3">
                            <Mail className="w-5 h-5 text-yellow-600 mt-0.5" />
                            <div>
                                <h3 className="font-semibold text-yellow-900">Verifica tu cuenta</h3>
                                <p className="text-yellow-800 text-sm mt-1">
                                    Necesitas confirmar tu correo electrónico para continuar.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <Paragraph className="text-[13px] text-gray-500">
                            Hemos enviado un correo de verificación a tu dirección de email. Revisa tu bandeja de entrada y haz clic en el enlace para confirmar tu cuenta.
                        </Paragraph>
                    </div>

                    <div className="space-y-3">
                        <Button asChild className="w-full h-11 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl">
                            <Link href="/login">
                                Ir al inicio de sesión
                            </Link>
                        </Button>

                        <div className="text-center">
                            <Link href="/" className="text-gray-600 hover:text-gray-800 text-sm underline">
                                Volver al inicio
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </AuthWrapper>
    );
} 