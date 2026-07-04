export default function EmptyState({
    title = 'Belum ada data',
    description,
    action,
}) {
    return (
        <div className="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center">
            <p className="text-base font-semibold text-slate-950">{title}</p>
            {description && (
                <p className="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                    {description}
                </p>
            )}
            {action && <div className="mt-5">{action}</div>}
        </div>
    );
}
