import PublicLayout from '@/layouts/public/PublicLayout';
import ParticipantLayout from '@/layouts/participant/ParticipantLayout';

import { Hero } from './components/Hero';
import { NextEvent } from './components/NextEvent';

import type { Event } from '@/types';

interface Props {
    nextEvents: Event[];
    layout: 'public' | 'participant';
}

export default function Home({ nextEvents, layout }: Props) {

    const Layout = layout === 'public' ? PublicLayout : ParticipantLayout;

    return (
        <Layout>
            <Hero />
            <NextEvent nextEvents={nextEvents} />
        </Layout>
    );
}
