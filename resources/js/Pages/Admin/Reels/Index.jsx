import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { useState } from 'react';

function AddReelForm() {
    const [type, setType] = useState('file');
    const [title, setTitle] = useState('');
    const [videoUrl, setVideoUrl] = useState('');
    const [video, setVideo] = useState(null);
    const [processing, setProcessing] = useState(false);
    const [error, setError] = useState('');

    const reset = () => {
        setTitle('');
        setVideoUrl('');
        setVideo(null);
    };

    const submit = (e) => {
        e.preventDefault();
        setError('');
        if (type === 'file' && !video) return;
        if (type === 'link' && !videoUrl.trim()) return;

        const formData = new FormData();
        formData.append('type', type);
        if (title) formData.append('title', title);
        if (type === 'file') formData.append('video', video);
        if (type === 'link') formData.append('video_url', videoUrl);

        setProcessing(true);
        router.post(route('admin.reels.store'), formData, {
            preserveScroll: true,
            forceFormData: true,
            onFinish: () => setProcessing(false),
            onSuccess: reset,
            onError: (errors) =>
                setError(errors.video ?? errors.video_url ?? ''),
        });
    };

    return (
        <form
            onSubmit={submit}
            className="space-y-3 rounded-lg bg-white p-6 shadow dark:bg-gray-800"
        >
            <h3 className="font-semibold text-gray-900 dark:text-white">
                إضافة ريل جديد
            </h3>

            <div className="flex items-center gap-4 text-sm">
                <label className="flex items-center gap-1.5">
                    <input
                        type="radio"
                        checked={type === 'file'}
                        onChange={() => setType('file')}
                    />
                    رفع ملف فيديو
                </label>
                <label className="flex items-center gap-1.5">
                    <input
                        type="radio"
                        checked={type === 'link'}
                        onChange={() => setType('link')}
                    />
                    رابط (يوتيوب شورتس، إنستجرام...)
                </label>
            </div>

            <input
                type="text"
                className="block w-full rounded-md border-gray-300 text-sm shadow-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"
                placeholder="عنوان/وصف الريل (اختياري)"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
            />

            {type === 'file' ? (
                <input
                    type="file"
                    accept="video/mp4,video/webm,video/quicktime"
                    className="block w-full text-sm text-gray-700 dark:text-gray-200"
                    onChange={(e) => setVideo(e.target.files[0] ?? null)}
                />
            ) : (
                <input
                    type="text"
                    className="block w-full rounded-md border-gray-300 text-sm shadow-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"
                    placeholder="الرابط — https://..."
                    value={videoUrl}
                    onChange={(e) => setVideoUrl(e.target.value)}
                />
            )}

            {error && <p className="text-xs text-red-600">{error}</p>}

            <button
                type="submit"
                disabled={processing}
                className="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-60 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700"
            >
                {processing ? 'جاري الإضافة...' : '+ إضافة الريل'}
            </button>
        </form>
    );
}

export default function Index({ reels }) {
    const togglePublished = (reel) => {
        router.put(
            route('admin.reels.update', reel.id),
            { is_published: !reel.is_published },
            { preserveScroll: true },
        );
    };

    const destroy = (reel) => {
        if (!confirm('تحذف الريل ده؟')) return;
        router.delete(route('admin.reels.destroy', reel.id), {
            preserveScroll: true,
        });
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    الريلز
                </h2>
            }
        >
            <Head title="الريلز" />

            <div className="py-12">
                <div className="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <AddReelForm />

                    <div className="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                        <h3 className="mb-4 font-semibold text-gray-900 dark:text-white">
                            الريلز الحالية
                        </h3>

                        <ul className="space-y-2">
                            {reels.map((reel) => (
                                <li
                                    key={reel.id}
                                    className="flex items-center justify-between rounded bg-gray-50 px-3 py-2 text-sm dark:bg-gray-700"
                                >
                                    <span className="text-gray-700 dark:text-gray-200">
                                        {reel.title || '(بدون عنوان)'}
                                        <span className="ms-2 text-xs text-brand-600">
                                            (
                                            {reel.type === 'file'
                                                ? 'ملف مرفوع'
                                                : 'رابط خارجي'}
                                            )
                                        </span>
                                    </span>
                                    <span className="flex items-center gap-3">
                                        <button
                                            onClick={() =>
                                                togglePublished(reel)
                                            }
                                            className={`text-xs hover:underline ${
                                                reel.is_published
                                                    ? 'text-green-700 dark:text-green-400'
                                                    : 'text-gray-500'
                                            }`}
                                        >
                                            {reel.is_published
                                                ? 'منشور'
                                                : 'مخفي'}
                                        </button>
                                        <button
                                            onClick={() => destroy(reel)}
                                            className="text-xs text-red-600 hover:underline"
                                        >
                                            حذف
                                        </button>
                                    </span>
                                </li>
                            ))}

                            {reels.length === 0 && (
                                <p className="text-sm text-gray-500">
                                    لسه مفيش ريلز.
                                </p>
                            )}
                        </ul>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
