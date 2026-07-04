import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

const emptyLink = {
    title: '',
    document_type: 'draft',
    drive_url: '',
    notes: '',
    version_label: '',
};

export default function Form({ guidanceLog = null, options = {} }) {
    const isEdit = Boolean(guidanceLog);
    const { data, setData, post, put, processing, errors } = useForm({
        meeting_date: guidanceLog?.meeting_date ?? '',
        meeting_mode: guidanceLog?.meeting_mode ?? 'offline',
        topic: guidanceLog?.topic ?? '',
        summary: guidanceLog?.summary ?? '',
        supervisor_direction: guidanceLog?.supervisor_direction ?? '',
        action_items: guidanceLog?.action_items ?? '',
        deadline: guidanceLog?.deadline ?? '',
        document_links: guidanceLog?.document_links?.length ? guidanceLog.document_links : [],
    });

    const submit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('guidance-logs.update', guidanceLog.id));
            return;
        }
        post(route('guidance-logs.store'));
    };

    const setLink = (index, key, value) => {
        setData('document_links', data.document_links.map((link, current) => (
            current === index ? { ...link, [key]: value } : link
        )));
    };

    const addLink = () => setData('document_links', [...data.document_links, { ...emptyLink }]);
    const removeLink = (index) => setData('document_links', data.document_links.filter((_, current) => current !== index));

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Logbook bimbingan"
                    title={isEdit ? 'Edit Logbook' : 'Buat Logbook'}
                    description={isEdit ? 'Perbarui draft atau revisi sebelum dikirim kembali ke pembimbing.' : 'Catat hasil bimbingan dan tautan dokumen pendukung.'}
                    actions={
                        <Link href={route('guidance-logs.index')} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Kembali
                        </Link>
                    }
                    meta={isEdit ? <StatusBadge value={guidanceLog.status} /> : null}
                />
            }
        >
            <Head title={isEdit ? 'Edit Logbook' : 'Buat Logbook'} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    <form onSubmit={submit} className="space-y-6">
                        {isEdit && guidanceLog.status === 'revision_requested' && (
                            <div className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                                Logbook ini perlu revisi. Perbarui catatan, dokumen, atau action item sesuai arahan pembimbing sebelum submit ulang.
                            </div>
                        )}

                        <SectionCard title="Detail Pertemuan" description="Isi tanggal, mode, topik, ringkasan, dan tindak lanjut bimbingan.">
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <InputLabel htmlFor="meeting_date" value="Tanggal bimbingan" />
                                    <input id="meeting_date" type="date" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.meeting_date} onChange={(e) => setData('meeting_date', e.target.value)} />
                                    <InputError message={errors.meeting_date} className="mt-2" />
                                </div>
                                <div>
                                    <InputLabel htmlFor="meeting_mode" value="Mode bimbingan" />
                                    <select id="meeting_mode" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.meeting_mode} onChange={(e) => setData('meeting_mode', e.target.value)}>
                                        {(options.meetingModes ?? []).map((mode) => <option key={mode} value={mode}>{mode}</option>)}
                                    </select>
                                    <InputError message={errors.meeting_mode} className="mt-2" />
                                </div>
                            </div>
                            <div className="mt-4">
                                <InputLabel htmlFor="topic" value="Topik" />
                                <input id="topic" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.topic} onChange={(e) => setData('topic', e.target.value)} />
                                <InputError message={errors.topic} className="mt-2" />
                            </div>
                            <div className="mt-4">
                                <InputLabel htmlFor="summary" value="Ringkasan" />
                                <textarea id="summary" rows="4" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.summary} onChange={(e) => setData('summary', e.target.value)} />
                                <InputError message={errors.summary} className="mt-2" />
                            </div>
                            <div className="mt-4">
                                <InputLabel htmlFor="supervisor_direction" value="Arahan pembimbing" />
                                <textarea id="supervisor_direction" rows="3" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.supervisor_direction} onChange={(e) => setData('supervisor_direction', e.target.value)} />
                            </div>
                            <div className="mt-4 grid gap-4 sm:grid-cols-[1fr_220px]">
                                <div>
                                    <InputLabel htmlFor="action_items" value="Action item" />
                                    <textarea id="action_items" rows="3" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.action_items} onChange={(e) => setData('action_items', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel htmlFor="deadline" value="Deadline tindak lanjut" />
                                    <input id="deadline" type="date" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.deadline} onChange={(e) => setData('deadline', e.target.value)} />
                                    <InputError message={errors.deadline} className="mt-2" />
                                </div>
                            </div>
                        </SectionCard>

                        <SectionCard title="Link Dokumen Google Drive" description="Simpan tautan Google Drive saja. Pastikan akses sudah diberikan ke pembimbing dan admin terkait.">
                            <div className="flex items-center justify-between gap-3">
                                <h3 className="text-base font-semibold text-slate-950">Daftar link</h3>
                                <button type="button" onClick={addLink} className="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tambah Link</button>
                            </div>
                            <p className="mt-2 rounded-md border border-sky-200 bg-sky-50 p-3 text-sm leading-6 text-sky-900">
                                Dokumen asli tidak diupload ke portal. Cek izin akses Drive sebelum submit agar pembimbing dapat membuka dokumen.
                            </p>
                            <div className="mt-4 space-y-4">
                                {data.document_links.map((link, index) => (
                                    <div key={index} className="rounded-md border border-slate-200 p-4">
                                        <div className="grid gap-3 sm:grid-cols-2">
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Judul dokumen" value={link.title} onChange={(e) => setLink(index, 'title', e.target.value)} />
                                            <select className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={link.document_type} onChange={(e) => setLink(index, 'document_type', e.target.value)}>
                                                {(options.documentTypes ?? []).map((type) => <option key={type} value={type}>{type}</option>)}
                                            </select>
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:col-span-2" placeholder="https://drive.google.com/..." value={link.drive_url} onChange={(e) => setLink(index, 'drive_url', e.target.value)} />
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Label versi" value={link.version_label ?? ''} onChange={(e) => setLink(index, 'version_label', e.target.value)} />
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Catatan" value={link.notes ?? ''} onChange={(e) => setLink(index, 'notes', e.target.value)} />
                                        </div>
                                        {data.document_links.length > 0 && (
                                            <button type="button" onClick={() => removeLink(index)} className="mt-3 text-sm font-semibold text-rose-700">Hapus link</button>
                                        )}
                                    </div>
                                ))}
                                {data.document_links.length === 0 && (
                                    <p className="rounded-md bg-slate-50 p-3 text-sm text-slate-600">
                                        Belum ada link dokumen.
                                    </p>
                                )}
                            </div>
                            <InputError message={errors.document_links} className="mt-2" />
                        </SectionCard>

                        <div className="flex flex-wrap items-center gap-3">
                            <PrimaryButton disabled={processing}>{processing ? 'Menyimpan...' : isEdit ? 'Simpan Perubahan' : 'Simpan Draft'}</PrimaryButton>
                            <Link href={route('guidance-logs.index')} className="text-sm font-semibold text-slate-600 hover:text-slate-900">Batal</Link>
                        </div>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
