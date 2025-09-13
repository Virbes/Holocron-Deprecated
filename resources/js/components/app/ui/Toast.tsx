import { toast } from 'sonner';

type ToastPosition = 'top-left' | 'top-center' | 'top-right' | 'bottom-left' | 'bottom-center' | 'bottom-right';
type ToastAction = {
    label: string;
    onClick: () => void;
}

interface ToastOptions {
    position?: ToastPosition;
    duration?: number;
    description?: string;
    action?: ToastAction;
}

class ToastService {
    private getBaseClassName(type: string): string {
        const baseClasses = "!shadow-md !rounded-lg !p-4 !font-medium";

        switch (type) {
            case 'success':
                return `${baseClasses} !bg-primary !text-white`;
            case 'error':
                return `${baseClasses} !bg-red-600 !text-white`;
            case 'warning':
                return `${baseClasses} !bg-yellow-600 !text-white`;
            case 'info':
                return `${baseClasses} !bg-blue-600 !text-white`;
            default:
                return `${baseClasses} !bg-[#14314F] !text-white`;
        }
    }

    private showToast(
        type: 'success' | 'error' | 'warning' | 'info',
        message: string,
        description?: string,
        position: ToastPosition = 'bottom-right',
        duration: number = 5000,
        action?: ToastAction
    ) {
        const className = this.getBaseClassName(type);
        const options = {
            description,
            duration,
            position,
            className,
            action
        };

        switch (type) {
            case 'success':
                toast.success(message, options);
                break;
            case 'error':
                toast.error(message, options);
                break;
            case 'warning':
                toast.warning(message, options);
                break;
            case 'info':
                toast.info(message, options);
                break;
        }
    }

    success(message: string, description?: string, position?: ToastPosition, duration?: number, action?: ToastAction) {
        this.showToast('success', message, description, position, duration, action);
    }

    error(message: string, description?: string, position?: ToastPosition, duration?: number, action?: ToastAction) {
        this.showToast('error', message, description, position, duration, action);
    }

    warning(message: string, description?: string, position?: ToastPosition, duration?: number, action?: ToastAction) {
        this.showToast('warning', message, description, position, duration, action);
    }

    info(message: string, description?: string, position?: ToastPosition, duration?: number, action?: ToastAction) {
        this.showToast('info', message, description, position, duration, action);
    }

    custom(message: string, options: ToastOptions = {}) {
        const { position = 'bottom-right', duration = 5000, description, action } = options;

        toast(message, {
            description,
            duration,
            position,
            className: "!bg-[#14314F] !text-white !shadow-md !rounded-lg !p-4 !font-medium",
            action
        });
    }
}


export const Toast = new ToastService();

export const ToastComponent = () => {
    return null;
};