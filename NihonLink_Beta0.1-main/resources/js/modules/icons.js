/**
 * icons.js – Pembantu ikon Lucide yang konsisten (ukuran & ketebalan garis seragam).
 */
import {
    Bookmark,
    Calendar,
    Camera,
    Check,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    Clapperboard,
    ClipboardCheck,
    Clock,
    Compass,
    ExternalLink,
    Eye,
    EyeOff,
    Heart,
    Info,
    LayoutDashboard,
    List,
    Lock,
    LogIn,
    LogOut,
    Mail,
    Map,
    MapPin,
    Menu,
    PenLine,
    Plus,
    Search,
    Settings,
    ShoppingBag,
    Star,
    Sun,
    Moon,
    Store,
    User,
    UserPlus,
    Users,
    Utensils,
    X,
    createElement,
    createIcons,
} from 'lucide';

export const ICONS = {
    bookmark: Bookmark,
    calendar: Calendar,
    camera: Camera,
    check: Check,
    'chevron-down': ChevronDown,
    'chevron-left': ChevronLeft,
    'chevron-right': ChevronRight,
    'chevron-up': ChevronUp,
    clapperboard: Clapperboard,
    'clipboard-check': ClipboardCheck,
    clock: Clock,
    compass: Compass,
    'external-link': ExternalLink,
    eye: Eye,
    'eye-off': EyeOff,
    heart: Heart,
    info: Info,
    'layout-dashboard': LayoutDashboard,
    list: List,
    lock: Lock,
    'log-in': LogIn,
    'log-out': LogOut,
    mail: Mail,
    map: Map,
    'map-pin': MapPin,
    menu: Menu,
    'pen-line': PenLine,
    plus: Plus,
    search: Search,
    settings: Settings,
    'shopping-bag': ShoppingBag,
    star: Star,
    sun: Sun,
    moon: Moon,
    store: Store,
    user: User,
    'user-plus': UserPlus,
    users: Users,
    utensils: Utensils,
    x: X,
};

const LUCIDE_BY_KEBAB = Object.fromEntries(
    Object.entries(ICONS).map(([key, def]) => [
        key.replace(/-([a-z])/g, (_, ch) => ch.toUpperCase()).replace(/^[a-z]/, (ch) => ch.toUpperCase()),
        def,
    ]),
);

/**
 * Render HTML SVG Lucide secara aman untuk template string JS.
 */
export function iconSvg(name, { className = 'nl-icon', size = 16, strokeWidth = 1.75 } = {}) {
    const def = ICONS[name] || ICONS['map-pin'];
    const svg = createElement(def, {
        width: size,
        height: size,
        'stroke-width': strokeWidth,
        class: className,
        'aria-hidden': 'true',
    });
    return svg.outerHTML;
}

/**
 * Hidrasi semua elemen [data-lucide] di dalam root.
 */
export function hydrateIcons(root = document) {
    createIcons({
        icons: LUCIDE_BY_KEBAB,
        nameAttr: 'data-lucide',
        attrs: {
            width: 16,
            height: 16,
            'stroke-width': 1.75,
            'aria-hidden': 'true',
        },
        root,
    });
}
