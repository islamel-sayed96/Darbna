import { router } from '@inertiajs/react';
import { useEffect, useState } from 'react';

function remainingMs(endsAt) {
    return Math.max(0, new Date(endsAt).getTime() - Date.now());
}

export default function PreviewCountdown({ endsAt }) {
    const [remaining, setRemaining] = useState(() => remainingMs(endsAt));

    useEffect(() => {
        const interval = setInterval(() => {
            const left = remainingMs(endsAt);
            setRemaining(left);

            if (left <= 0) {
                clearInterval(interval);
                router.reload();
            }
        }, 1000);

        return () => clearInterval(interval);
    }, [endsAt]);

    const minutes = Math.floor(remaining / 60000);
    const seconds = Math.floor((remaining % 60000) / 1000);

    return (
        <span className="inline-flex items-center gap-1.5 whitespace-nowrap rounded-md bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
            ⏱ معاينة مجانية — باقي {minutes}:{String(seconds).padStart(2, '0')}
        </span>
    );
}
