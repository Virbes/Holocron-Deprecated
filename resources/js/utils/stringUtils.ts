export const onlyNumbers = (value: string): string => {
    return value.replace(/[^0-9]/g, '');
}

type FormatNumber = '(###) ###-####' | '###-###-####';
export const formatPhoneNumber = (value: string, format: FormatNumber): string => {

    const numbers = value.replace(/\D/g, '');

    let formattedNumber = '';

    if (format === '(###) ###-####') {
        if (numbers.length > 0) {
            formattedNumber = `(${numbers.slice(0, 3)}`;

            if (numbers.length > 3) {
                formattedNumber += `) ${numbers.slice(3, 6)}`;

                if (numbers.length > 6) {
                    formattedNumber += `-${numbers.slice(6, 10)}`;
                }
            }
        }
    }

    if (format === '###-###-####') {
        if (numbers.length > 0) {
            formattedNumber = `${numbers.slice(0, 3)}`;

            if (numbers.length > 3) {
                formattedNumber += `-${numbers.slice(3, 6)}`;

                if (numbers.length > 6) {
                    formattedNumber += `-${numbers.slice(6, 10)}`;
                }
            }
        }
    }

    return formattedNumber;
}