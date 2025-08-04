import { Header } from '@/components/app/Header';
import { Footer } from '@/components/app/Footer';

interface Props {
    children: React.ReactNode
}

export const PrivateLayout = ({ children }: Props) => {
    return (
        <div className="flex flex-col min-h-screen bg-gray-900">
            <Header />

            <main className="flex-grow flex flex-col items-center justify-center space-y-4 relative overflow-hidden">
                {children}
            </main>

            <Footer />
        </div>
    );
}