import type { BaseEntity } from './index';

export interface EventType extends BaseEntity {
    id: number;
    name: string;
    description: string | null;
}

export interface Event extends BaseEntity {
    id: number;

    event_type: EventType;
    event_type_id: number;

    name: string;
    image: string | null;
    image_url: string | null;
    description: string | null;
    location: string | null;
    country: string | null;
    state: string | null;
    start_date: string;
    end_date: string | null;
    max_participants: number | null;
    extra_data: Record<string, unknown>;
    
    event_categories: EventCategory[];
}

export interface EventCategory extends BaseEntity {
    id: number;

    event: Event;
    event_id: number;

    name: string;
    description: string | null;
    distance: number | null;
    extra_data: Record<string, unknown>;
}