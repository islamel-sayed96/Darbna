const VISUALS = [
    {
        key: 'code',
        gradient: 'from-indigo-500 to-blue-600',
        match: ['html', 'css', 'js', 'javascript', 'جافا سكريبت', 'جافاسكريبت', 'برمجة', 'تطوير', 'كود', 'react'],
        Icon: (props) => (
            <svg {...props} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5}>
                <polyline points="8 6 3 12 8 18" strokeLinecap="round" strokeLinejoin="round" />
                <polyline points="16 6 21 12 16 18" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
        ),
    },
    {
        key: 'bag',
        gradient: 'from-emerald-500 to-teal-600',
        match: ['شوبيفاي', 'shopify', 'تجارة', 'متجر', 'بيع', 'ecommerce', 'e-commerce'],
        Icon: (props) => (
            <svg {...props} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5}>
                <rect x="4" y="7" width="16" height="13" rx="2" strokeLinejoin="round" />
                <path d="M8 7a4 4 0 0 1 8 0" strokeLinecap="round" />
            </svg>
        ),
    },
    {
        key: 'megaphone',
        gradient: 'from-pink-500 to-rose-600',
        match: ['تسويق', 'ماركتينج', 'marketing', 'سوشيال', 'social', 'اعلان', 'إعلان'],
        Icon: (props) => (
            <svg {...props} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5}>
                <polygon points="3 10 3 14 7 14 13 18 13 6 7 10" strokeLinejoin="round" />
                <path d="M16 9a3 3 0 0 1 0 6" strokeLinecap="round" />
            </svg>
        ),
    },
];

const DEFAULT_VISUAL = {
    key: 'book',
    gradient: 'from-brand-500 to-brand-700',
    Icon: (props) => (
        <svg {...props} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5}>
            <rect x="4" y="3" width="16" height="18" rx="2" strokeLinejoin="round" />
            <line x1="8" y1="3" x2="8" y2="21" />
        </svg>
    ),
};

function visualFor(material) {
    const haystack = `${material.title} ${material.category?.name ?? ''} ${material.description ?? ''}`.toLowerCase();

    return (
        VISUALS.find((visual) => visual.match.some((word) => haystack.includes(word))) ??
        DEFAULT_VISUAL
    );
}

export default function MaterialCover({ material, className = 'h-40 w-full' }) {
    if (material.thumbnail_path) {
        return (
            <img
                src={`/storage/${material.thumbnail_path}`}
                alt=""
                className={`${className} object-cover`}
            />
        );
    }

    const { gradient, Icon } = visualFor(material);

    return (
        <div
            className={`flex items-center justify-center bg-gradient-to-br ${gradient} ${className}`}
        >
            <Icon className="h-14 w-14 text-white/90" />
        </div>
    );
}
