import { Link, useForm } from '@inertiajs/react';
import { FormEventHandler, useState } from 'react';
import { Eye, EyeOff } from 'lucide-react';

import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import InputError from '@/components/input-error';

import { SliderLogin } from '@/pages/auth/SliderLogin';
import { H1, H2, Span } from '@/components/app/ui/Typography';

type LoginForm = {
    email: string;
    password: string;
    remember: boolean;
};

interface LoginProps {
    canResetPassword: boolean;
}

export default function Login({ canResetPassword }: LoginProps) {

    const [showPassword, setShowPassword] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm<Required<LoginForm>>({
        email: 'virbes@virsato.com',
        password: 'nopoliceplease',
        remember: false,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <div className="h-screen md:flex bg-gray-50">
            {/* Login Section */}
            <div className="flex flex-col items-center justify-center px-6 py-8 md:px-8 lg:px-12 md:w-5/12">
                <div className="w-full max-w-md space-y-8">
                    <div className="space-y-2">
                        <H1>
                            <Link href="/" className="text-2xl font-bold text-black">Holocrón</Link>
                        </H1>
                        <H2>Iniciar sesión</H2>
                    </div>

                    <form onSubmit={submit} className="space-y-4">
                        <div className="space-y-2">
                            <Input
                                type="email"
                                autoComplete="email"
                                placeholder="Usuario o correo electrónico"
                                className="w-full h-11 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                name="email"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                            />
                            <InputError message={errors.email} />
                        </div>

                        <div className="relative space-y-2">
                            <div className="relative">
                                <Input
                                    type={showPassword ? "text" : "password"}
                                    autoComplete="current-password"
                                    placeholder="Contraseña"
                                    name="password"
                                    value={data.password}
                                    onChange={(e) => setData('password', e.target.value)}
                                    className="w-full h-11 px-3 py-2 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                />
                                <button
                                    type="button"
                                    className="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-500 hover:text-slate-700 cursor-pointer"
                                    onClick={() => setShowPassword(!showPassword)}
                                >
                                    {showPassword ? <Eye size={20} /> : <EyeOff size={20} />}
                                </button>
                            </div>
                            <InputError message={errors.password} />
                        </div>

                        <div>
                            {canResetPassword && (
                                <Link href="#" className="ml-auto text-sm text-gray-500 hover:text-gray-700 font-medium underline" tabIndex={5}>
                                    Olvidé mi contraseña
                                </Link>
                            )}
                        </div>

                        <Button
                            type="submit"
                            disabled={processing}
                            className="w-full h-11 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl focus:outline-none focus:shadow-outline cursor-pointer font-primary"
                        >
                            Iniciar sesión
                        </Button>
                    </form>

                    <div className="space-y-4">
                        <div className="relative">
                            <div className="absolute inset-0 flex items-center">
                                <span className="w-full border-t border-gray-300"></span>
                            </div>
                            <div className="relative flex justify-center text-xs uppercase">
                                <Span className="bg-gray-50 px-2">O continúa con</Span>
                            </div>
                        </div>

                        <div className="flex gap-4">
                            <Button className="flex-1 flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white cursor-pointer">
                                <img src="/images/icons/facebook.png" alt="Facebook" className="w-5 h-5" />
                                Facebook
                            </Button>
                            <Button className="flex-1 flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 cursor-pointer">
                                <img src="/images/icons/google.svg" alt="Google" className="w-5 h-5" />
                                Google
                            </Button>
                        </div>
                    </div>

                    <div className="text-center">
                        <Span className="text-sm">¿No tienes una cuenta? </Span>
                        <Link href={route('register')} className="text-blue-600 hover:text-blue-500">
                            Regístrate
                        </Link>
                    </div>
                </div>
            </div>

            {/* Slider Section */}
            <div className="hidden md:block md:w-7/12">
                <SliderLogin />
            </div>
        </div>
    );
}