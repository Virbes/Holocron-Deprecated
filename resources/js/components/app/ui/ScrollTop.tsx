import { Button } from '@/components/ui/button';
import { ArrowUp } from 'lucide-react';

export const ScrollTop = () => {
    return (
        <div className="fixed bottom-4 right-4 z-50"    >
            <Button
                variant="outline"
                className="w-11 h-11 rounded-2xl shadow-lg border-0 bg-gradient-to-br from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white hover:text-white cursor-pointer transition-all duration-200 hover:scale-105 focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 flex justify-center items-center"
                onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
            >
                <ArrowUp className="!w-5 !h-5" />
            </Button>
        </div>
    )
}