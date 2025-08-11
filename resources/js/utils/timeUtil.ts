import { format as formatDate } from 'date-fns';

export const now = (baseDate: Date | string | null = new Date(), locale: string = 'es-ES') => {
    if (!baseDate) baseDate = new Date();

    const date = new Date(baseDate);

    const api = {
        get: () => new Date(date),
        toISOString: () => date.toISOString(),
        toDateString: () => date.toLocaleDateString(locale, {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }),
        getHour: (hour12: boolean = true) => date.toLocaleTimeString(locale, {
            hour: '2-digit',
            minute: '2-digit',
            hour12: hour12
        }),
        toDateForInput: () => formatDateForInput(date),
        toLocaleDateString: () => date.toLocaleDateString(locale),
        format: (format: string) => formatDate(date, format),

        addDays(days: number) {
            date.setDate(date.getDate() + days);
            return api;
        },

        addDay() {
            return api.addDays(1);
        },

        subDays(days: number) {
            date.setDate(date.getDate() - days);
            return api;
        },

        subDay() {
            return api.subDays(1);
        },

        addHours(hours: number) {
            date.setHours(date.getHours() + hours);
            return api;
        },

        subHours(hours: number) {
            date.setHours(date.getHours() - hours);
            return api;
        },

        addMinutes(minutes: number) {
            date.setMinutes(date.getMinutes() + minutes);
            return api;
        },

        subMinutes(minutes: number) {
            date.setMinutes(date.getMinutes() - minutes);
            return api;
        },
    };

    return api;
}


/**
 * Formats a date to the 'yyyy-MM-dd' format for input fields.
 * @param date - The date to format (can be a string or a Date object).
 * @returns The date formatted as a string.
 */
export const formatDateForInput = (date: string | Date): string => {
    const d = new Date(date);
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

export const daysLeft = (date: string | Date): string => {
    const now = new Date();
    const endDate = new Date(date);
    const timeDiff = endDate.getTime() - now.getTime() + (1000 * 60 * 60 * 24);
    const daysLeft = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
    return `${daysLeft} days left`;
}