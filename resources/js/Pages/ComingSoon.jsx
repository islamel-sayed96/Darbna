import SiteLayout from '@/Layouts/SiteLayout';
import { Head, Link } from '@inertiajs/react';

export default function ComingSoon({ title, message, points = [] }) {
    return (
        <SiteLayout>
            <Head title={title} />

            <div className="relative overflow-hidden">
                <div className="pointer-events-none absolute left-1/2 top-0 h-80 w-80 -translate-x-1/2 -translate-y-1/3 rounded-full bg-brand-200/50 blur-3xl dark:bg-brand-900/20" />

                <div className="relative mx-auto flex max-w-2xl flex-col items-center px-4 py-24 text-center sm:px-6 lg:px-8">
                    <span className="inline-flex items-center gap-2 rounded-full bg-brand-100 px-4 py-1.5 text-xs font-semibold tracking-wide text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">
                        <span className="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-500" />
                        قريبًا
                    </span>

                    <div className="mt-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-white text-brand-600 shadow-lg ring-1 ring-black/5 dark:bg-gray-800 dark:text-brand-300 dark:ring-white/10">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth={1.5}
                            className="h-9 w-9"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                d="M12 6v6l4 2M12 21a9 9 0 100-18 9 9 0 000 18Z"
                            />
                        </svg>
                    </div>

                    <h1 className="mt-7 text-3xl font-bold text-gray-900 dark:text-white">
                        {title}
                    </h1>
                    <p className="mx-auto mt-3 max-w-md text-gray-600 dark:text-gray-300">
                        {message ?? 'بنجهز المحتوى ده بعناية عشان يستاهل وقتك. تابعنا، مش هياخد وقت طويل.'}
                    </p>

                    {points.length > 0 && (
                        <ul className="mx-auto mt-8 w-full max-w-sm space-y-3">
                            {points.map((point) => (
                                <li
                                    key={point}
                                    className="flex items-start gap-3 rounded-xl bg-white/70 px-4 py-3 text-right text-sm text-gray-700 shadow-sm ring-1 ring-black/5 dark:bg-gray-800/70 dark:text-gray-200 dark:ring-white/10"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        className="mt-0.5 h-4 w-4 shrink-0 text-brand-600 dark:text-brand-400"
                                    >
                                        <path
                                            strokeLinecap="round"
                                            strokeLinejoin="round"
                                            d="M4.5 12.75l6 6 9-13.5"
                                        />
                                    </svg>
                                    <span>{point}</span>
                                </li>
                            ))}
                        </ul>
                    )}

                    <Link
                        href={route('home')}
                        className="mt-10 rounded-md bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-500"
                    >
                        رجوع للرئيسية
                    </Link>
                </div>
            </div>
        </SiteLayout>
    );
}
