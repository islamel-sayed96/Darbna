import SiteLayout from '@/Layouts/SiteLayout';
import { Head } from '@inertiajs/react';

export default function Index({ reels }) {
    return (
        <SiteLayout>
            <Head title="ريلز" />

            <div className="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
                <h1 className="mb-8 text-2xl font-bold text-gray-900 dark:text-white">
                    ريلز
                </h1>

                <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    {reels.map((reel) => (
                        <div
                            key={reel.id}
                            className="overflow-hidden rounded-lg bg-black shadow"
                        >
                            <div className="aspect-[9/16] w-full">
                                {reel.type === 'file' ? (
                                    <video
                                        src={`/storage/${reel.video_path}`}
                                        controls
                                        playsInline
                                        className="h-full w-full object-cover"
                                    />
                                ) : reel.youtube_id ? (
                                    <iframe
                                        src={`https://www.youtube-nocookie.com/embed/${reel.youtube_id}`}
                                        title={reel.title || 'ريل'}
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowFullScreen
                                        className="h-full w-full border-0"
                                    />
                                ) : (
                                    <a
                                        href={reel.video_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="flex h-full w-full flex-col items-center justify-center gap-2 p-4 text-center text-sm text-gray-300 hover:bg-gray-900"
                                    >
                                        <span>شاهد الريل من المصدر</span>
                                        <span className="text-brand-400 underline">
                                            فتح الرابط ↗
                                        </span>
                                    </a>
                                )}
                            </div>
                            {reel.title && (
                                <p className="p-2 text-xs text-gray-200">
                                    {reel.title}
                                </p>
                            )}
                        </div>
                    ))}
                </div>

                {reels.length === 0 && (
                    <p className="text-sm text-gray-500">
                        لسه مفيش ريلز، تابعونا قريبًا.
                    </p>
                )}
            </div>
        </SiteLayout>
    );
}
