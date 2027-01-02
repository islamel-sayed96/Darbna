import MaterialCover from '@/Components/MaterialCover';
import PreviewCountdown from '@/Components/PreviewCountdown';
import SiteLayout from '@/Layouts/SiteLayout';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { useRef, useState } from 'react';

export default function Show({ material, hasAccess, preview }) {
    const { auth } = usePage().props;
    const [purchasing, setPurchasing] = useState(false);
    const isFree = Number(material.price) === 0;
    const previewActive = Boolean(preview?.active);
    const canView = hasAccess || isFree || previewActive;
    const iframeRef = useRef(null);

    const goFullscreen = () => {
        iframeRef.current?.requestFullscreen?.();
    };

    const purchase = () => {
        if (!auth.user) {
            router.visit(
                route('login', { redirect: route('materials.show', material.slug) }),
            );
            return;
        }

        setPurchasing(true);
        router.post(
            route('purchases.materials.store', material.id),
            {},
            { onFinish: () => setPurchasing(false) },
        );
    };

    if (material.html_path) {
        return (
            <SiteLayout>
                <Head title={material.title} />

                <div className="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                    <div className="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-white px-5 py-3 shadow dark:bg-gray-800">
                        <div>
                            <h1 className="text-lg font-bold text-gray-900 dark:text-white">
                                {material.title}
                            </h1>
                            {material.course && (
                                <p className="text-xs text-gray-500">
                                    ملحقة بكورس:{' '}
                                    <Link
                                        href={route(
                                            'courses.show',
                                            material.course.slug,
                                        )}
                                        className="text-brand-600 hover:underline"
                                    >
                                        {material.course.title}
                                    </Link>
                                </p>
                            )}
                        </div>

                        <div className="flex items-center gap-3">
                            {!isFree && (
                                <span className="text-lg font-bold text-brand-600">
                                    {material.price} {material.currency}
                                </span>
                            )}

                            {canView && (
                                <button
                                    onClick={goFullscreen}
                                    className="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    ملء الشاشة ⛶
                                </button>
                            )}

                            {hasAccess ? (
                                <span className="rounded-md bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">
                                    المادة مفتوحة ليك
                                </span>
                            ) : (
                                <>
                                    {previewActive && (
                                        <PreviewCountdown endsAt={preview.ends_at} />
                                    )}
                                    {!isFree && (
                                        <button
                                            onClick={purchase}
                                            disabled={purchasing}
                                            className="rounded-md bg-brand-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-brand-500 disabled:opacity-60"
                                        >
                                            {purchasing
                                                ? 'جاري التحويل للدفع...'
                                                : 'اشترك في المادة'}
                                        </button>
                                    )}
                                </>
                            )}
                        </div>
                    </div>

                    <div className="mt-3 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        {canView ? (
                            <iframe
                                ref={iframeRef}
                                src={route(
                                    'materials.html-content',
                                    material.id,
                                )}
                                title={material.title}
                                sandbox="allow-scripts allow-same-origin allow-forms allow-popups allow-popups-to-escape-sandbox"
                                allow="fullscreen"
                                allowFullScreen
                                className="h-[calc(100vh-9rem)] w-full border-0"
                            />
                        ) : (
                            <div className="flex h-64 items-center justify-center p-8 text-center text-sm text-gray-500">
                                {preview
                                    ? 'خلصت مدة المعاينة المجانية — اشترك في المادة عشان تكمل.'
                                    : 'محتوى المادة مقفول — اشترك في المادة الأول عشان تقدر تشوفه.'}
                            </div>
                        )}
                    </div>
                </div>
            </SiteLayout>
        );
    }

    return (
        <SiteLayout>
            <Head title={material.title} />

            <div className="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
                <div className="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <MaterialCover material={material} className="h-56 w-full" />

                    <div className="p-8">
                        <p className="text-sm text-brand-600">
                            {material.category?.name ?? 'عام'}
                        </p>
                        <h1 className="mt-1 text-3xl font-bold text-gray-900 dark:text-white">
                            {material.title}
                        </h1>
                        {material.course && (
                            <p className="mt-2 text-sm text-gray-500">
                                ملحقة بكورس:{' '}
                                <Link
                                    href={route(
                                        'courses.show',
                                        material.course.slug,
                                    )}
                                    className="text-brand-600 hover:underline"
                                >
                                    {material.course.title}
                                </Link>
                            </p>
                        )}

                        <p className="mt-4 text-gray-700 dark:text-gray-300">
                            {material.description}
                        </p>

                        <div className="mt-6 flex flex-wrap items-center gap-4">
                            <span className="text-2xl font-bold text-brand-600">
                                {isFree
                                    ? 'مجانية'
                                    : `${material.price} ${material.currency}`}
                            </span>

                            {hasAccess ? (
                                <span className="rounded-md bg-green-100 px-4 py-2 text-sm font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">
                                    المادة مفتوحة ليك
                                </span>
                            ) : (
                                <>
                                    {previewActive && (
                                        <PreviewCountdown endsAt={preview.ends_at} />
                                    )}
                                    {!isFree && (
                                        <button
                                            onClick={purchase}
                                            disabled={purchasing}
                                            className="rounded-md bg-brand-600 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-500 disabled:opacity-60"
                                        >
                                            {purchasing
                                                ? 'جاري التحويل للدفع...'
                                                : 'اشترك في المادة'}
                                        </button>
                                    )}
                                </>
                            )}
                        </div>
                    </div>
                </div>

                <div className="mt-8 rounded-lg bg-white p-8 shadow dark:bg-gray-800">
                    <h2 className="mb-4 text-xl font-semibold text-gray-900 dark:text-white">
                        صفحات المادة
                    </h2>

                    <ul className="space-y-1">
                        {material.pages.map((page) => (
                            <li key={page.id}>
                                {canView ? (
                                    <Link
                                        href={route(
                                            'material-pages.show',
                                            page.id,
                                        )}
                                        className="block rounded px-2 py-1.5 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700"
                                    >
                                        {page.title}
                                    </Link>
                                ) : (
                                    <div className="px-2 py-1.5 text-sm text-gray-400">
                                        {page.title}
                                    </div>
                                )}
                            </li>
                        ))}

                        {material.pages.length === 0 && (
                            <p className="text-sm text-gray-500">
                                سيتم إضافة المحتوى قريبًا.
                            </p>
                        )}
                    </ul>
                </div>
            </div>
        </SiteLayout>
    );
}
