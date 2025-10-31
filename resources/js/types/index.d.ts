import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

// تعريف نوع الشكوى بناءً على قاعدة البيانات
export interface Complaint {
    id: number;
    complaint_type: string;
    urgency_level: string;
    incident_date: string;
    title: string;
    description: string;
    involved_parties: string | null;
    submitter_name: string | null;
    status: 'new' | 'in_progress' | 'resolved';
    created_at: string;
    updated_at: string;
}

// تعريف نوع الإحصائيات
export interface Stats {
    total: number;
    new: number;
    in_progress: number;
    resolved: number;
    weekly: number;
    monthly: number;
}


export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;
