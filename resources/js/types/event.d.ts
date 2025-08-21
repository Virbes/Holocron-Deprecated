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

    image: string | null;
    image_url: string | null;

    name: string;
    slug: string;
    
    description: string | null;
    location: string | null;
    country: string | null;
    state: string | null;
    start_date: string;
    end_date: string | null;
    max_participants: number | null;
    extra_data: Record<string, unknown>;
    
    event_categories: EventCategory[];

    // Campos adicionales para eventos deportivos
    registration_deadline?: string;
    entry_fee?: number;
    prize_pool?: number;
    difficulty_level?: 'Beginner' | 'Intermediate' | 'Advanced' | 'Expert';
    terrain_type?: string;
    elevation_gain?: number;
    route_map_url?: string;
    gpx_file_url?: string;
    sponsors?: Sponsor[];
    awards?: Award[];
    kit_requirements?: KitRequirement[];
    rules?: string[];
    contact_info?: ContactInfo;
    social_media?: SocialMedia;
    testimonials?: Testimonial[];
}

export interface Testimonial {
    id: number;
    name: string;
    avatar?: string;
    rating: number;
    comment: string;
    event: string;
    date: string;
}

export interface EventCategory extends BaseEntity {
    id: number;

    event: Event;
    event_id: number;

    name: string;
    description: string | null;
    distance: number | null;
    extra_data: Record<string, unknown>;
    
    // Campos adicionales para categorías
    age_group?: string;
    gender?: string;
    time_limit?: number;
    checkpoints?: Checkpoint[];
}

export interface Sponsor {
    id: number;
    name: string;
    logo: string;
    website?: string;
    description?: string;
}

export interface Award {
    id: number;
    name: string;
    description: string;
    icon: string;
    value?: number;
}

export interface KitRequirement {
    id: number;
    name: string;
    description: string;
    is_mandatory: boolean;
    icon: string;
}

export interface Checkpoint {
    id: number;
    name: string;
    distance: number;
    description?: string;
    coordinates?: {
        lat: number;
        lng: number;
    };
}

export interface ContactInfo {
    organizer_name: string;
    email: string;
    phone?: string;
    website?: string;
}

export interface SocialMedia {
    facebook?: string;
    instagram?: string;
    twitter?: string;
    youtube?: string;
}