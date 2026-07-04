import EmptyState from '@/Components/EmptyState';
import PageHeader from '@/Components/PageHeader';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Show({ guidanceLog }) {
    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Rekap logbook"
                    title={guidanceLog.topic}
                    description={`${guidanceLog.student} - ${guidanceLog.department}`}
                    actions={
                        <Link href={route('admin.guidance-logs.index')} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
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
                    <SectionCard title="Ringkasan Logbook" description="Tampilan read-only untuk admin departemen atau kepala departemen sesuai scope.">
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

                    <SectionCard title="Status Review" description="Informasi keputusan pembimbing ditampilkan read-only untuk monitoring.">
                        <div className="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                            <p><span className="font-semibold text-slate-900">Submitted:</span> {guidanceLog.submitted_at || '-'}</p>
                            <p><span className="font-semibold text-slate-900">Direview:</span> {guidanceLog.reviewed_at || '-'}</p>
                            <p><span className="font-semibold text-slate-900">Reviewer:</span> {guidanceLog.reviewed_by || '-'}</p>
                        </div>
                        {guidanceLog.review_notes && <p className="mt-3 rounded-md bg-amber-50 p-3 text-sm text-amber-800">{guidanceLog.review_notes}</p>}
                    </SectionCard>

                    <SectionCard title="Link Dokumen" description="Drive access tetap dikelola di luar portal.">
                        <div className="mt-4 space-y-3">
                            {guidanceLog.document_links.map((link) => (
                                <a key={link.id} href={link.drive_url} target="_blank" rel="noreferrer" className="block rounded-md border border-slate-200 p-3 text-sm hover:border-emerald-200 hover:bg-emerald-50">
                                    <span className="block font-semibold text-slate-900">{link.title}</span>
                                    <span className="mt-1 block text-slate-600">{link.document_type}</span>
                                </a>
                            ))}
                            {guidanceLog.document_links.length === 0 && <EmptyState title="Tidak ada link dokumen" description="Mahasiswa belum menambahkan dokumen pendukung." />}
                        </div>
                    </SectionCard>

                    <SectionCard title="Komentar" description="Komentar pembimbing dan catatan review.">
                        <div className="mt-4 space-y-3">
                            {guidanceLog.comments.map((comment) => (
                                <div key={comment.id} className="rounded-md bg-slate-50 p-3 text-sm">
                                    <p className="font-semibold text-slate-900">{comment.author}</p>
                                    <p className="mt-1 whitespace-pre-line text-slate-600">{comment.comment}</p>
                                </div>
                            ))}
                            {guidanceLog.comments.length === 0 && <EmptyState title="Belum ada komentar" description="Belum ada catatan review pada logbook ini." />}
                        </div>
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
