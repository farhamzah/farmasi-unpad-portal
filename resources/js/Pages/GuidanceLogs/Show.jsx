import PrimaryButton from '@/Components/PrimaryButton';
import PageHeader from '@/Components/PageHeader';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Show({ guidanceLog, canEdit = false, canSubmit = false }) {
    const submitForm = useForm({});

    const submitLog = () => {
        submitForm.post(route('guidance-logs.submit', guidanceLog.id), { preserveScroll: true });
    };

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Detail logbook"
                    title={guidanceLog.topic}
                    description={`${guidanceLog.student} - ${guidanceLog.study_program}`}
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
                    <SectionCard>
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p className="text-sm font-semibold text-emerald-700">{guidanceLog.meeting_date}</p>
                                <h3 className="mt-1 text-xl font-semibold text-slate-950">Ringkasan bimbingan</h3>
                                <p className="mt-2 text-sm text-slate-600">Status dan aksi logbook mahasiswa.</p>
                            </div>
                            <StatusBadge value={guidanceLog.status} />
                        </div>
                        <div className="mt-5 flex flex-wrap gap-3">
                            {canEdit && (
                                <Link href={route('guidance-logs.edit', guidanceLog.id)} className="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">
                                    Edit
                                </Link>
                            )}
                            {canSubmit && (
                                    <PrimaryButton onClick={submitLog} disabled={submitForm.processing}>{submitForm.processing ? 'Mengirim...' : 'Submit ke Pembimbing'}</PrimaryButton>
                            )}
                        </div>
                    </SectionCard>

                    <section className="grid gap-4 lg:grid-cols-2">
                        <TextBlock title="Ringkasan" value={guidanceLog.summary} />
                        <TextBlock title="Arahan pembimbing" value={guidanceLog.supervisor_direction || '-'} />
                        <TextBlock title="Action item" value={guidanceLog.action_items || '-'} />
                        <TextBlock title="Deadline" value={guidanceLog.deadline || '-'} />
                    </section>

                    <SectionCard title="Status Review" description="Setelah disubmit, keputusan dan catatan pembimbing akan muncul di sini.">
                        <div className="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                            <p><span className="font-semibold text-slate-900">Submitted:</span> {guidanceLog.submitted_at || '-'}</p>
                            <p><span className="font-semibold text-slate-900">Direview:</span> {guidanceLog.reviewed_at || '-'}</p>
                            <p><span className="font-semibold text-slate-900">Reviewer:</span> {guidanceLog.reviewed_by || '-'}</p>
                        </div>
                        {guidanceLog.review_notes && <p className="mt-3 rounded-md bg-amber-50 p-3 text-sm text-amber-800">{guidanceLog.review_notes}</p>}
                    </SectionCard>

                    <DocumentLinks links={guidanceLog.document_links} />
                    <Comments comments={guidanceLog.comments} />

                    <Link href={route('guidance-logs.index')} className="inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Kembali ke Logbook
                    </Link>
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
        <SectionCard title="Link Dokumen" description="Akses Drive dikelola di luar portal. Pastikan pembimbing/admin sudah diberi akses.">
            <div className="mt-4 space-y-3">
                {links.map((link) => (
                    <a key={link.id} href={link.drive_url} target="_blank" rel="noreferrer" className="block rounded-md border border-slate-200 p-3 text-sm hover:border-emerald-200 hover:bg-emerald-50">
                        <span className="block font-semibold text-slate-900">{link.title}</span>
                        <span className="mt-1 block text-slate-600">{link.document_type} {link.version_label ? `| ${link.version_label}` : ''}</span>
                    </a>
                ))}
                {links.length === 0 && <p className="text-sm text-slate-600">Belum ada link dokumen.</p>}
            </div>
        </SectionCard>
    );
}

function Comments({ comments = [] }) {
    return (
        <SectionCard title="Komentar">
            <div className="mt-4 space-y-3">
                {comments.map((comment) => (
                    <div key={comment.id} className="rounded-md bg-slate-50 p-3 text-sm">
                        <p className="font-semibold text-slate-900">{comment.author}</p>
                        <p className="mt-1 whitespace-pre-line text-slate-600">{comment.comment}</p>
                    </div>
                ))}
                {comments.length === 0 && <p className="text-sm text-slate-600">Belum ada komentar.</p>}
            </div>
        </SectionCard>
    );
}
