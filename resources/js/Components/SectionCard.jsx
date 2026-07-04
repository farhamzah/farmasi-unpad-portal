export default function SectionCard({
    title,
    description,
    actions,
    children,
    className = '',
}) {
    return (
        <section
            className={`rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/60 ${className}`}
        >
            {(title || description || actions) && (
                <div className="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            {title && (
                                <h2 className="text-base font-semibold text-slate-950">
                                    {title}
                                </h2>
                            )}
                            {description && (
                                <p className="mt-1 text-sm leading-6 text-slate-600">
                                    {description}
                                </p>
                            )}
                        </div>
                        {actions && (
                            <div className="flex flex-col gap-2 sm:flex-row">
                                {actions}
                            </div>
                        )}
                    </div>
                </div>
            )}
            <div className="p-5 sm:p-6">{children}</div>
        </section>
    );
}
