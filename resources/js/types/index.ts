export * from './auth';
export * from './navigation';
export * from './ui';

import type { Auth } from './auth';

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    auth: Auth;
    sidebarOpen: boolean;
    [key: string]: unknown;
};

export interface User {
  id: number
  name: string
  email: string
  avatar?: string | null
  roles: string[]   // 👈 FIX
  is_active: boolean
  created_at: string
}
