import { cn } from '@/lib/utils';
import { Header } from '@/components/app/Header';
import { Footer } from '@/components/app/Footer';

interface Props {
    children: React.ReactNode
    isHeaderStatic?: boolean
}

export const PublicLayout = ({ children, isHeaderStatic = true }: Props) => {
    return (
        <div className="flex flex-col min-h-screen">
            <div className={cn(isHeaderStatic && "fixed top-0 left-0 right-0 z-50")}>
                <Header />
            </div>

            {isHeaderStatic && <div className="h-[63px]" />}

            <main>
                {children}
            </main>

            <Footer />
        </div>
    );
}