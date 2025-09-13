import { Button } from '@/components/ui/button';
import { LoaderCircle } from 'lucide-react';

import type { } from '@/types';
import { cn } from '@/lib/utils';

interface Props {
    processing: boolean;
    textProcessing?: string;
    children: React.ReactNode;
    className?: string;
    type?: 'submit' | 'button';
    onClick?: () => void;
    disabled?: boolean;
}

export const Submit = ({ processing, textProcessing = 'Guardando...', children, className, type = 'submit', onClick, disabled }: Props) => {
    return (
        <Button
            type={type}
            disabled={processing || disabled}
            className={cn('cursor-pointer', className)}
            onClick={onClick}
        >
            {processing ? (
                <>
                    <LoaderCircle className="h-4 w-4 animate-spin" />
                    {textProcessing}
                </>
            ) : (
                <>
                    {children}
                </>
            )}
        </Button>
    )
}