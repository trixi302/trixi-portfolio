import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User | null;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
    badge?: number;
}

export interface PortfolioProject {
    id: number;
    title: string;
    description: string;
    category: string;
    tech_stack: string | null;
    thumbnail_path: string | null;
    project_url: string | null;
    created_at: string;
    updated_at: string;
}

export interface InboxMessage {
    id: number;
    sender_name: string;
    sender_email: string;
    subject: string;
    body: string;
    is_read: boolean;
    created_at: string;
    updated_at: string;
}

export interface SharedData {
    [key: string]: unknown;
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    notice?: string | null;
    unreadCount?: number;
    ziggy: {
        location: string;
        url: string;
        port: null | number;
        defaults: Record<string, unknown>;
        routes: Record<string, string>;
    };
}

export interface User {
    id: number;
    name: string;
    email: string;
    is_owner: boolean;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;
