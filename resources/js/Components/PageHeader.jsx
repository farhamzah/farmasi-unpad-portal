export default function PageHeader({
    eyebrow,
    title,
    description,
    actions,
    meta,
}) {
    return (
        <div className="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div className="min-w-0">
                {eyebrow && (
                    <p className="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">
                        {eyebrow}
                    </p>
                )}
                <h1 className="mt-1 text-2xl font-semibold tracking-normal text-slate-950 sm:text-3xl">
                    {title}
                </h1>
                {description && (
                    <p className="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                        {description}
                    </p>
                )}
                {meta && <div className="mt-3">{meta}</div>}
            </div>

            {actions && (
                <div className="flex flex-col gap-2 sm:flex-row sm:items-center">
                    {actions}
                </div>
            )}
        </div>
    );
}
