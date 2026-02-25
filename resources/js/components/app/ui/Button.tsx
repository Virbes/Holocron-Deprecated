import type { ComponentProps } from 'react';
import { Button as ButtonShadcn } from '@/components/ui/button';
import { LoaderCircle } from 'lucide-react';

import { cn } from '@/lib/utils';

interface SubmitProps {
    processing: boolean;
    textProcessing?: string;
    children: React.ReactNode;
    className?: string;
    type?: 'submit' | 'button';
    onClick?: () => void;
    disabled?: boolean;
}

export const Submit = ({ processing, textProcessing = 'Guardando...', children, className, type = 'submit', onClick, disabled }: SubmitProps) => {
    return (
        <ButtonShadcn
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
        </ButtonShadcn>
    )
}




type ButtonProps = ComponentProps<typeof ButtonShadcn>;

export const Button = ({ className, ...props }: ButtonProps) => {
    return (
        <ButtonShadcn
            {...props}
            className={cn('cursor-pointer rounded-full bg-slate-600 hover:bg-slate-500', className)}
        />
    );
};
