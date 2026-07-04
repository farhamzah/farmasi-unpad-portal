import EmptyState from '@/Components/EmptyState';
import InputError from '@/Components/InputError';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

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
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Review logbook"
                    title={guidanceLog.topic}
                    description={`${guidanceLog.student} - ${guidanceLog.department}`}
                    actions={
                        <Link href={route('supervisor.guidance-logs.index')} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Kembali
                        </Link>
                    }
                    meta={
                        <div className="flex flex-wrap gap-2">
                            <StatusBadge value={guidanceLog.status} />
                            <StatusBadge value={guidanceLog.meeting_mode} />
                        </div>
                    }
                />
            }
        >
            <Head title={guidanceLog.topic} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <SectionCard title="Ringkasan Logbook" description="Detail catatan bimbingan yang dikirim mahasiswa untuk review.">
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p className="text-sm font-semibold text-emerald-700">{guidanceLog.student} - {guidanceLog.department}</p>
                                <h3 className="mt-1 text-2xl font-semibold text-slate-950">{guidanceLog.topic}</h3>
                                <p className="mt-2 text-sm text-slate-600">{guidanceLog.meeting_date} | {guidanceLog.meeting_mode}</p>
                            </div>
                            <StatusBadge value={guidanceLog.status} />
                        </div>
                    </SectionCard>

                    <section className="grid gap-4 lg:grid-cols-2">
                        <TextBlock title="Ringkasan" value={guidanceLog.summary} />
                        <TextBlock title="Arahan pembimbing" value={guidanceLog.supervisor_direction || '-'} />
                        <TextBlock title="Action item" value={guidanceLog.action_items || '-'} />
                        <TextBlock title="Deadline" value={guidanceLog.deadline || '-'} />
                    </section>

                    {canReview && (
                        <SectionCard title="Keputusan Review" description="Pembimbing utama dapat approve atau meminta revisi. Co-supervisor dapat memberi komentar jika diizinkan policy.">
                            <form onSubmit={review} className="mt-4 space-y-3">
                                <select className="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:max-w-xs" value={reviewForm.data.decision} onChange={(e) => reviewForm.setData('decision', e.target.value)}>
                                    <option value="approved">Approve</option>
                                    <option value="revision_requested">Minta revisi</option>
                                </select>
                                <textarea rows="3" className="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Catatan review" value={reviewForm.data.review_notes} onChange={(e) => reviewForm.setData('review_notes', e.target.value)} />
                                <InputError message={reviewForm.errors.review_notes || reviewForm.errors.decision} />
                                <PrimaryButton disabled={reviewForm.processing}>{reviewForm.processing ? 'Menyimpan...' : 'Simpan Keputusan'}</PrimaryButton>
                            </form>
                        </SectionCard>
                    )}

                    <DocumentLinks links={guidanceLog.document_links} />

                    <SectionCard title="Komentar" description="Komentar tersimpan sebagai jejak review bimbingan.">
                        <div className="mt-4 space-y-3">
                            {guidanceLog.comments.map((item) => (
                                <div key={item.id} className="rounded-md bg-slate-50 p-3 text-sm">
                                    <p className="font-semibold text-slate-900">{item.author}</p>
                                    <p className="mt-1 whitespace-pre-line text-slate-600">{item.comment}</p>
                                </div>
                            ))}
                            {guidanceLog.comments.length === 0 && <EmptyState title="Belum ada komentar" description="Tambahkan komentar jika ada catatan untuk mahasiswa." />}
                        </div>
                        {canComment && (
                            <form onSubmit={comment} className="mt-4 space-y-3">
                                <textarea rows="3" className="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Tambah komentar" value={commentForm.data.comment} onChange={(e) => commentForm.setData('comment', e.target.value)} />
                                <label className="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="checkbox" checked={commentForm.data.is_internal} onChange={(e) => commentForm.setData('is_internal', e.target.checked)} />
                                    Catatan internal
                                </label>
                                <InputError message={commentForm.errors.comment} />
                                <PrimaryButton disabled={commentForm.processing}>{commentForm.processing ? 'Menyimpan...' : 'Tambah Komentar'}</PrimaryButton>
                            </form>
                        )}
                    </SectionCard>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function TextBlock({ title, value }) {
    return (
        <SectionCard title={title}>
            <p className="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{value}</p>
        </SectionCard>
    );
}

function DocumentLinks({ links = [] }) {
    return (
        <SectionCard title="Link Dokumen" description="Pastikan akun pembimbing memiliki akses Drive sebelum membuka dokumen.">
            <div className="mt-4 space-y-3">
                {links.map((link) => (
                    <a key={link.id} href={link.drive_url} target="_blank" rel="noreferrer" className="block rounded-md border border-slate-200 p-3 text-sm hover:border-emerald-200 hover:bg-emerald-50">
                        <span className="block font-semibold text-slate-900">{link.title}</span>
                        <span className="mt-1 block text-slate-600">{link.document_type}</span>
                    </a>
                ))}
                {links.length === 0 && <EmptyState title="Tidak ada link dokumen" description="Mahasiswa belum menambahkan tautan dokumen pendukung." />}
            </div>
        </SectionCard>
    );
}
