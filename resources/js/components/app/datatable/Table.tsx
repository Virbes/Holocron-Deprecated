import { cn } from "@/lib/utils"
import { router, usePage } from '@inertiajs/react';
import { ChevronDown, ChevronLeftIcon, ChevronRightIcon } from 'lucide-react';

import type { Paginated } from '@/types';
import { Button } from "@/components/ui";


export const Table = ({ children, className }: { children: React.ReactNode; className?: string; }) => {
    return (
        <table className={cn("w-full overflow-x-auto", className)}>
            {children}
        </table>
    )
}


export const Thead = ({ className, children }: { className?: string, children: React.ReactNode }) => {
    return (
        <thead className={className}>
            {children}
        </thead>
    )
}


export const Tbody = ({ className, children }: { className?: string, children: React.ReactNode }) => {
    return (
        <tbody className={className}>
            {children}
        </tbody>
    )
}


export const Tr = ({ className, children, onClick }: { className?: string, children: React.ReactNode, onClick?: () => void }) => {
    return (
        <tr className={cn(className)} onClick={onClick}>
            {children}
        </tr>
    )
}

export const Th = ({ className, children, colName, sortable = false }: { className?: string, children: React.ReactNode, colName?: string, sortable?: boolean }) => {
    const { url } = usePage();

    const searchParams = new URLSearchParams(url.split('?')[1]);
    const currentSortBy = searchParams.get('sortBy');
    const currentSortDirection = searchParams.get('sortDirection') || 'asc';


    const handleSort = () => {
        if (!sortable) return;

        let newSortDirection = 'asc';

        if (currentSortBy === colName) {
            newSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
        }

        router.get(url, {
            sortBy: colName,
            sortDirection: newSortDirection,
        });
    };

    return (
        <th className={cn("h-10 px-4", className)} onClick={handleSort}>
            <div className="flex items-center justify-center">
                <span
                    className={`gap-1 flex w-fit uppercase text-start font-bold text-gray-700 hover:rounded-3xl border ${sortable && 'hover:border-gray-300 hover:bg-[#F6F6F8] cursor-pointer'} px-3 py-1 ${currentSortBy === colName ? '!text-green-700 bg-green-50 rounded-3xl' : 'border-transparent'}`}
                >
                    {children}
                    {currentSortBy === colName && (
                        <ChevronDown
                            className={`transition-transform ${currentSortDirection === 'asc' ? 'rotate-0' : 'rotate-180'}`}
                            size={15}
                        />
                    )}
                </span>
            </div>
        </th>
    )
}


export const Td = ({ className, children, onClick }: { className?: string, children: React.ReactNode, onClick?: () => void }) => {
    return (
        <td className={cn("px-3 py-4", className)} onClick={onClick}>
            <div className="flex items-center justify-center">
                {children}
            </div>
        </td>
    )
}



interface PaginatorProps {
    dataset: Paginated<unknown>;
    textPrevious?: string;
    textNext?: string;
}

export const Paginator = ({ dataset, textPrevious, textNext }: PaginatorProps) => {

    const { url } = usePage();

    const newUrl = (() => {
        try {
            const fullUrl = url.startsWith('http') ? url : `${window.location.origin}${url}`;
            const urlObj = new URL(fullUrl);
            urlObj.searchParams.delete('contact');
            return urlObj.pathname + urlObj.search;
        } catch (error) {
            console.error('Error processing URL:', error);
            return url;
        }
    })();

    return (
        <div className="mt-4 flex justify-center items-center">
            <nav>
                <ul className="pagination flex gap-1">
                    <Button
                        disabled={dataset.current_page === 1}
                        onClick={() =>
                            router.get(
                                newUrl,
                                { page: dataset.current_page - 1 },
                                { preserveState: true, replace: true }
                            )
                        }
                        variant="outline"
                        size="sm"
                        className={cn("flex items-center justify-center",
                            textPrevious ? 'gap-1 !pr-3' : "w-8 h-8",
                            dataset.current_page === 1 ?
                                "text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed" :
                                "text-[#38425F] bg-white rounded-lg shadow-md cursor-pointer"
                        )}
                    >
                        <ChevronLeftIcon size={20} /> {textPrevious && textPrevious}
                    </Button>
                    {renderPaginationLinks(dataset, (page: number) =>
                        router.get(
                            newUrl,
                            { page },
                            { preserveState: true, replace: true }
                        )
                    )}
                    <Button
                        disabled={dataset.current_page === dataset.last_page}
                        variant="outline"
                        size="sm"
                        onClick={() =>
                            router.get(
                                newUrl,
                                { page: dataset.current_page + 1 },
                                { preserveState: true, replace: true }
                            )
                        }
                        className={cn("flex items-center justify-center",
                            textNext ? 'gap-1 !pl-3' : "w-8 h-8",
                            dataset.current_page === dataset.last_page ?
                                "text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed" :
                                "text-[#38425F] bg-white rounded-lg shadow-md cursor-pointer"
                        )}
                    >
                        {textNext && textNext} <ChevronRightIcon size={20} />
                    </Button>
                </ul>
            </nav>
        </div >
    )
}


const renderPaginationLinks = (dataset: Paginated<unknown>, goToPage: (page: number) => void) => {
    const totalPages = dataset.last_page;
    const currentPage = dataset.current_page;
    const maxVisiblePages = 6;

    let pages: (number | string)[] = [];

    if (totalPages <= maxVisiblePages) {
        pages = Array.from({ length: totalPages }, (_, i) => i + 1);
    } else {
        const startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        const endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

        if (startPage > 1) {
            pages.push(1, 2, "...");
        }

        for (let i = startPage; i <= endPage; i++) {
            pages.push(i);
        }

        if (endPage < totalPages) {
            pages.push("...", totalPages - 1, totalPages);
        }
    }

    return pages.map((page, i) => {
        if (page === "...") {
            return (
                <span key={i} className="px-3 py-1 text-gray-500">
                    ...
                </span>
            );
        }

        return (
            <Button
                key={i}
                variant="outline"
                size="sm"
                disabled={page === currentPage}
                onClick={() => goToPage(page as number)}
                className={cn("font-medium text-sm w-8 h-8",
                    page === currentPage
                        ? "text-white bg-gray-900 rounded-lg border-blue-200 flex items-center justify-center shadow-md"
                        : "text-[#38425F] bg-white rounded-lg flex items-center justify-center shadow-md cursor-pointer"
                )}
            >
                {page}
            </Button>
        );
    });
};