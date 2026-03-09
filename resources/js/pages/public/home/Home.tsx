import { PublicLayout } from '@/layouts/public/PublicLayout';

import { Hero } from './components/Hero';
import { NextEvent } from './components/NextEvent';

import type { Event } from '@/types';

interface Props {
    nextEvents: Event[]
}

export default function Home({ nextEvents }: Props) {
    return (
        <PublicLayout>
            <Hero />
            <NextEvent nextEvents={nextEvents} />
        </PublicLayout>
    );
}
