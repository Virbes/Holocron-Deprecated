import { Table, Tbody, Td, Th, Thead, Tr } from '@/components/app/datatable';
import { Avatarx } from '@/components/app/ui';
import { Event, Paginated, Column } from '@/types';
import { now } from '@/utils/timeUtil';
import { Link } from '@inertiajs/react';

interface Props {
    events: Paginated<Event>;
    columns: Column[];
}

export const Datatable = ({ events, columns }: Props) => {
    return (
        <Table className="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <Thead>
                <Tr className="text-xs text-gray-700 uppercase !bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    {columns.map((col, index) => {
                        return (
                            <Th
                                key={index}
                                colName={col.colName}
                                sortable={col.sortable}
                            >
                                {col.label}
                            </Th>
                        )
                    })}
                </Tr>
            </Thead>

            <Tbody>
                {events.data.map((event) => (
                    <Tr key={event.id} className="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        {columns.map((col) => {
                            const value = (() => {
                                switch (col.colName) {

                                    case 'image': return (
                                        <Avatarx
                                            className="rounded-full w-16 h-16 border border-gray-50"
                                            src={event.image_url || ''}
                                            alt={event.name}
                                            fallback={event.name || 'H'}
                                        />
                                    );

                                    case 'event_type': return (
                                        <span className="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {event.event_type.name}
                                        </span>
                                    )

                                    case 'name': return (
                                        <span className="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {event.name}
                                        </span>
                                    )

                                    case 'categories': return (
                                        <span className="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {event.event_categories.map((category) => category.name).join(', ')}
                                        </span>
                                    )

                                    case 'start_date': return (
                                        <span className="px-6 py-4 first-letter:uppercase">
                                            {now(event.start_date).toDateString()}
                                        </span>
                                    )

                                    case 'action': return (

                                        <span className="px-6 py-4 text-blue-500 hover:underline cursor-pointer">
                                            <Link href="#">Ver evento</Link>
                                        </span>
                                    )

                                    default:
                                        return null;
                                }
                            })();

                            return <Td key={col.colName}>{value}</Td>;
                        })}
                    </Tr>
                ))}
            </Tbody>
        </Table>
    )
}