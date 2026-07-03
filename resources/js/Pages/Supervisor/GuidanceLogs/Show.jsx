import InputError from '@/Components/InputError';
import PrimaryButton from '@/Components/PrimaryButton';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

const badgeClass = (status) => {
    if (status === 'approved') return 'bg-emerald-100 text-emerald-800';
    if (status === 'submitted') return 'bg-sky-100 text-sky-800';
    if (status === 'revision_requested') return 'bg-amber-100 text-amber-900';
    return 'bg-slate-100 text-slate-700';
};

export default function Show({ guidanceLog, canReview = false, canComment = false }) {
    const reviewForm = useForm({ decision: 'approved', review_notes: '' });
    const commentForm = useForm({ comment: '', is_internal: false });

    const review = (e) => {
        e.preventDefault();
        reviewForm.post(route('supervisor.guidance-logs.review', guidanceLog.id), { preserveScroll: true });
    };

    const comment = (e) => {
        e.preventDefault();
        commentForm.post(route('supervisor.guidance-logs.comments.store', guidanceLog.id), {
            preserveScroll: true,
            onSuccess: () => commentForm.reset('comment', 'is_internal'),
        });
    };

    return (
        <AuthenticatedLayout header={<h2 className="text-xl font-semibold text-slate-900">Guidance review detail</h2>}>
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

                    {canReview && (
                        <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h3 className="text-base font-semibold text-slate-950">Review decision</h3>
                            <form onSubmit={review} className="mt-4 space-y-3">
                                <select className="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:max-w-xs" value={reviewForm.data.decision} onChange={(e) => reviewForm.setData('decision', e.target.value)}>
                                    <option value="approved">Approve</option>
                                    <option value="revision_requested">Request revision</option>
                                </select>
                                <textarea rows="3" className="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Review notes" value={reviewForm.data.review_notes} onChange={(e) => reviewForm.setData('review_notes', e.target.value)} />
                                <InputError message={reviewForm.errors.review_notes || reviewForm.errors.decision} />
                                <PrimaryButton disabled={reviewForm.processing}>Record decision</PrimaryButton>
                            </form>
                        </section>
                    )}

                    <DocumentLinks links={guidanceLog.document_links} />

                    <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 className="text-base font-semibold text-slate-950">Comments</h3>
                        <div className="mt-4 space-y-3">
                            {guidanceLog.comments.map((item) => (
                                <div key={item.id} className="rounded-md bg-slate-50 p-3 text-sm">
                                    <p className="font-semibold text-slate-900">{item.author}</p>
                                    <p className="mt-1 whitespace-pre-line text-slate-600">{item.comment}</p>
                                </div>
                            ))}
                            {guidanceLog.comments.length === 0 && <p className="text-sm text-slate-600">No comments yet.</p>}
                        </div>
                        {canComment && (
                            <form onSubmit={comment} className="mt-4 space-y-3">
                                <textarea rows="3" className="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Add comment" value={commentForm.data.comment} onChange={(e) => commentForm.setData('comment', e.target.value)} />
                                <label className="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="checkbox" checked={commentForm.data.is_internal} onChange={(e) => commentForm.setData('is_internal', e.target.checked)} />
                                    Internal note
                                </label>
                                <InputError message={commentForm.errors.comment} />
                                <PrimaryButton disabled={commentForm.processing}>Add comment</PrimaryButton>
                            </form>
                        )}
                    </section>

                    <Link href={route('supervisor.guidance-logs.index')} className="inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">Back to guidance reviews</Link>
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

function DocumentLinks({ links = [] }) {
    return (
        <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 className="text-base font-semibold text-slate-950">Document links</h3>
            <div className="mt-4 space-y-3">
                {links.map((link) => (
                    <a key={link.id} href={link.drive_url} target="_blank" rel="noreferrer" className="block rounded-md border border-slate-200 p-3 text-sm hover:border-emerald-200 hover:bg-emerald-50">
                        <span className="block font-semibold text-slate-900">{link.title}</span>
                        <span className="mt-1 block text-slate-600">{link.document_type}</span>
                    </a>
                ))}
                {links.length === 0 && <p className="text-sm text-slate-600">No document links.</p>}
            </div>
        </section>
    );
}
