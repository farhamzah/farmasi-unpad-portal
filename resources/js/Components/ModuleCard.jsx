import { Link } from '@inertiajs/react';

export default function ModuleCard({
    title,
    description,
    href,
    badge,
    metric,
    action = 'Buka',
    disabled = false,
}) {
    const body = (
        <>
            <div className="flex items-start justify-between gap-3">
                <div>
                    {badge && (
                        <span className="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-100">
                            {badge}
                        </span>
                    )}
                    <h3 className="mt-3 text-base font-semibold text-slate-950">
                        {title}
                    </h3>
                </div>
                {metric !== undefined && (
                    <span className="rounded-md bg-slate-100 px-2.5 py-1 text-sm font-semibold text-slate-800">
                        {metric}
                    </span>
                )}
            </div>
            <p className="mt-2 text-sm leading-6 text-slate-600">
                {description}
            </p>
            <span className="mt-5 inline-flex text-sm font-semibold text-emerald-800">
                {action}
            </span>
        </>
    );

    const className =
        'group rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60 transition hover:border-emerald-200 hover:bg-emerald-50/60';

    if (disabled || !href) {
        return (
            <div className={`${className} opacity-70 hover:border-slate-200 hover:bg-white`}>
                {body}
            </div>
        );
    }

    return (
        <Link href={href} className={className}>
            {body}
        </Link>
    );
}
