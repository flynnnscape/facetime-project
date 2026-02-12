import { usePage } from '@inertiajs/vue3';

export function useAcl() {
    const page = usePage<any>();

    const hasRole = (role: string) => {
        return page.props.auth?.roles?.includes(role);
    };

    const can = (permission: string) => {
        return page.props.auth?.permissions?.includes(permission);
    };

    return {
        hasRole,
        can,
    };
}
