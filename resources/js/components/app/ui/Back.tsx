import { ChevronLeft } from 'lucide-react';
import { router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';


interface Props {
    url: string;
    text?: string;
}

export const Back = ({ url, text = 'Back' }: Props) => {

    return (
        <Button variant="outline" onClick={() => router.visit(url)} className="cursor-pointer">
            <ChevronLeft className="w-4 h-4" />
            {text}
        </Button>
    )
}