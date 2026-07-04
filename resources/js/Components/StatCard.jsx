export default function StatCard({
    label,
    value,
    helper,
    accent = 'bg-emerald-700',
}) {
    return (
        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
            <div className={`h-1.5 w-12 rounded-full ${accent}`} />
            <p className="mt-4 text-3xl font-semibold tracking-normal text-slate-950">
                {value ?? 0}
            </p>
            <p className="mt-1 text-sm font-semibold text-slate-700">
                {label}
            </p>
            {helper && (
                <p className="mt-2 text-xs leading-5 text-slate-500">
                    {helper}
                </p>
            )}
        </div>
    );
}
