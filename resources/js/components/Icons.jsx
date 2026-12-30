import {
    ArrowRight,
    ArrowUpRight,
    Box,
    Check,
    Clock,
    Compass,
    Layers,
    LayoutGrid,
    Mail,
    MapPin,
    Menu,
    Phone,
    Plus,
    ShieldCheck,
    Terminal,
    X,
} from 'lucide-react';

const CAPABILITY_ICONS = {
    layers: Layers,
    grid: LayoutGrid,
    compass: Compass,
    cube: Box,
    shield: ShieldCheck,
    terminal: Terminal,
};

export function CapabilityIcon({ name, className = 'w-5 h-5' }) {
    const IconComponent = CAPABILITY_ICONS[name] ?? Layers;
    return <IconComponent className={className} strokeWidth={1.65} aria-hidden="true" />;
}

export {
    ArrowRight,
    ArrowUpRight,
    Check,
    Clock,
    Mail,
    MapPin,
    Menu,
    Phone,
    Plus,
    X,
};
