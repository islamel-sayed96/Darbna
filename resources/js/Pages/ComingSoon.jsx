import SiteLayout from '@/Layouts/SiteLayout';
import { Head, Link } from '@inertiajs/react';

export default function ComingSoon({ title, message }) {
    return (
        <SiteLayout>
            <Head title={title} />

            <div className="mx-auto flex max-w-2xl flex-col items-center px-4 py-24 text-center sm:px-6 lg:px-8">
                <div className="flex h-16 w-16 items-center justify-center rounded-full bg-brand-100 text-brand-600 dark:bg-brand-900/40 dark:text-brand-300">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth={1.5}
                        className="h-8 w-8"
                    >
                        <path
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            d="M12 6v6l4 2M12 21a9 9 0 100-18 9 9 0 000 18Z"
                        />
                    </svg>
                </div>

                <h1 className="mt-6 text-2xl font-bold text-gray-900 dark:text-white">
                    {title}
                </h1>
                <p className="mt-3 text-gray-600 dark:text-gray-300">
                    {message ?? 'القسم ده لسه بنجهزله محتوى كويس. تابعنا قريب هيبقى متاح!'}
                </p>

                <Link
                    href={route('home')}
                    className="mt-8 rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-500"
                >
                    رجوع للرئيسية
                </Link>
            </div>
        </SiteLayout>
    );
}
