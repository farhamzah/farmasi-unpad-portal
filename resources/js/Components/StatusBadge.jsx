const toneMap = {
    approved: 'bg-emerald-50 text-emerald-800 ring-emerald-200',
    published: 'bg-emerald-50 text-emerald-800 ring-emerald-200',
    valid: 'bg-emerald-50 text-emerald-800 ring-emerald-200',
    generated: 'bg-emerald-50 text-emerald-800 ring-emerald-200',
    open_registration: 'bg-emerald-50 text-emerald-800 ring-emerald-200',
    submitted: 'bg-sky-50 text-sky-800 ring-sky-200',
    scheduled: 'bg-sky-50 text-sky-800 ring-sky-200',
    under_review: 'bg-indigo-50 text-indigo-800 ring-indigo-200',
    under_supervisor_review: 'bg-indigo-50 text-indigo-800 ring-indigo-200',
    under_department_head_review: 'bg-indigo-50 text-indigo-800 ring-indigo-200',
    revision_requested: 'bg-amber-50 text-amber-900 ring-amber-200',
    needs_review: 'bg-amber-50 text-amber-900 ring-amber-200',
    need_review: 'bg-amber-50 text-amber-900 ring-amber-200',
    draft: 'bg-slate-100 text-slate-700 ring-slate-200',
    cancelled: 'bg-rose-50 text-rose-800 ring-rose-200',
    invalid: 'bg-rose-50 text-rose-800 ring-rose-200',
    archived: 'bg-slate-100 text-slate-700 ring-slate-200',
    completed: 'bg-slate-900 text-white ring-slate-900',
    offline: 'bg-slate-100 text-slate-700 ring-slate-200',
    online: 'bg-cyan-50 text-cyan-800 ring-cyan-200',
    hybrid: 'bg-violet-50 text-violet-800 ring-violet-200',
};

export function labelize(value) {
    return String(value ?? '-')
        .replaceAll('_', ' ')
        .replace(/\b\w/g, (letter) => letter.toUpperCase());
}

export default function StatusBadge({ value, children, tone, className = '' }) {
    const key = String(value ?? '').toLowerCase();
    const classes =
        tone ??
        toneMap[key] ??
        'bg-slate-100 text-slate-700 ring-slate-200';

    return (
        <span
            className={`inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-semibold leading-4 ring-1 ${classes} ${className}`}
        >
            {children ?? labelize(value)}
        </span>
    );
}
