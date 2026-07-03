import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

const badgeClass = (status) => {
    if (status === 'approved') return 'bg-emerald-100 text-emerald-800';
    if (status === 'submitted') return 'bg-sky-100 text-sky-800';
    if (status === 'revision_requested') return 'bg-amber-100 text-amber-900';
    if (status === 'cancelled') return 'bg-rose-100 text-rose-800';
    return 'bg-slate-100 text-slate-700';
};

export default function Show({ guidanceLog }) {
    return (
        <AuthenticatedLayout header={<h2 className="text-xl font-semibold text-slate-900">Guidance log overview</h2>}>
            <Head title={guidanceLog.topic} />

            <div className="py-8">
                <div className="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p className="text-sm font-semibold text-emerald-700">{guidanceLog.student} - {guidanceLog.department}</p>
                                <h3 className="mt-1 text-2xl font-semibold text-slate-950">{guidanceLog.topic}</h3>
                                <p className="mt-2 text-sm text-slate-600">{guidanceLog.meeting_date} | {guidanceLog.meeting_mode}</p>
                            </div>
                            <span className={`w-fit rounded-full px-3 py-1 text-xs font-semibold ${badgeClass(guidanceLog.status)}`}>{guidanceLog.status}</span>
                        </div>
                    </section>

                    <section className="grid gap-4 lg:grid-cols-2">
                        <TextBlock title="Summary" value={guidanceLog.summary} />
                        <TextBlock title="Supervisor direction" value={guidanceLog.supervisor_direction || '-'} />
                        <TextBlock title="Action items" value={guidanceLog.action_items || '-'} />
                        <TextBlock title="Deadline" value={guidanceLog.deadline || '-'} />
                    </section>

                    <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 className="text-base font-semibold text-slate-950">Review</h3>
                        <div className="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                            <p><span className="font-semibold text-slate-900">Submitted:</span> {guidanceLog.submitted_at || '-'}</p>
                            <p><span className="font-semibold text-slate-900">Reviewed:</span> {guidanceLog.reviewed_at || '-'}</p>
                            <p><span className="font-semibold text-slate-900">Reviewer:</span> {guidanceLog.reviewed_by || '-'}</p>
                        </div>
                        {guidanceLog.review_notes && <p className="mt-3 rounded-md bg-amber-50 p-3 text-sm text-amber-800">{guidanceLog.review_notes}</p>}
                    </section>

                    <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 className="text-base font-semibold text-slate-950">Document links</h3>
                        <div className="mt-4 space-y-3">
                            {guidanceLog.document_links.map((link) => (
                                <a key={link.id} href={link.drive_url} target="_blank" rel="noreferrer" className="block rounded-md border border-slate-200 p-3 text-sm hover:border-emerald-200 hover:bg-emerald-50">
                                    <span className="block font-semibold text-slate-900">{link.title}</span>
                                    <span className="mt-1 block text-slate-600">{link.document_type}</span>
                                </a>
                            ))}
                            {guidanceLog.document_links.length === 0 && <p className="text-sm text-slate-600">No document links.</p>}
                        </div>
                    </section>

                    <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 className="text-base font-semibold text-slate-950">Comments</h3>
                        <div className="mt-4 space-y-3">
                            {guidanceLog.comments.map((comment) => (
                                <div key={comment.id} className="rounded-md bg-slate-50 p-3 text-sm">
                                    <p className="font-semibold text-slate-900">{comment.author}</p>
                                    <p className="mt-1 whitespace-pre-line text-slate-600">{comment.comment}</p>
                                </div>
                            ))}
                            {guidanceLog.comments.length === 0 && <p className="text-sm text-slate-600">No comments yet.</p>}
                        </div>
                    </section>

                    <Link href={route('admin.guidance-logs.index')} className="inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">Back to overview</Link>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function TextBlock({ title, value }) {
    return (
        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 className="text-base font-semibold text-slate-950">{title}</h3>
            <p className="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{value}</p>
        </div>
    );
}
