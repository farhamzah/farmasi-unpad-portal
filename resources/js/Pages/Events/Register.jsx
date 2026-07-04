import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';

export default function Register({ event }) {
    const { data, setData, post, processing, errors } = useForm({
        title: '',
        presentation_type: 'paper',
        journal_title: '',
        journal_url: '',
        doi: '',
        abstract: '',
        document_drive_link: '',
        presentation_drive_link: '',
        notes: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('events.register.store', event.id));
    };

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Registrasi seminar"
                    title={event.title}
                    description="Isi data presentasi dan tautan dokumen. Pastikan akses Drive sudah diberikan kepada pembimbing dan admin departemen."
                />
            }
        >
            <Head title="Register seminar" />

            <div className="bg-slate-100 py-8">
                <form onSubmit={submit} className="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
                    <SectionCard
                        title="Data presentasi"
                        description="Gunakan data dummy untuk pengujian awal. URL dokumen harus dapat diakses reviewer."
                    >
                        <div className="space-y-4">
                            <div>
                                <InputLabel htmlFor="title" value="Judul presentasi" />
                                <TextInput id="title" className="mt-1 block w-full" value={data.title} onChange={(e) => setData('title', e.target.value)} />
                                <InputError message={errors.title} className="mt-2" />
                            </div>
                            <div>
                                <InputLabel htmlFor="presentation_type" value="Presentation type" />
                                <select
                                    id="presentation_type"
                                    className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    value={data.presentation_type}
                                    onChange={(e) => setData('presentation_type', e.target.value)}
                                >
                                    {['paper', 'journal_review', 'proposal', 'result', 'department_topic', 'other'].map((type) => (
                                        <option key={type} value={type}>{type}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <InputLabel htmlFor="abstract" value="Abstract / ringkasan" />
                                <textarea
                                    id="abstract"
                                    className="mt-1 block min-h-28 w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    value={data.abstract}
                                    onChange={(e) => setData('abstract', e.target.value)}
                                />
                                <InputError message={errors.abstract} className="mt-2" />
                            </div>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <InputLabel htmlFor="journal_title" value="Journal title" />
                                    <TextInput id="journal_title" className="mt-1 block w-full" value={data.journal_title} onChange={(e) => setData('journal_title', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel htmlFor="doi" value="DOI" />
                                    <TextInput id="doi" className="mt-1 block w-full" value={data.doi} onChange={(e) => setData('doi', e.target.value)} />
                                </div>
                            </div>
                            <div>
                                <InputLabel htmlFor="journal_url" value="Journal atau article URL" />
                                <TextInput
                                    id="journal_url"
                                    className="mt-1 block w-full"
                                    value={data.journal_url}
                                    onChange={(e) => setData('journal_url', e.target.value)}
                                />
                                <InputError message={errors.journal_url} className="mt-2" />
                            </div>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <InputLabel htmlFor="document_drive_link" value="Document Drive link" />
                                    <TextInput id="document_drive_link" className="mt-1 block w-full" value={data.document_drive_link} onChange={(e) => setData('document_drive_link', e.target.value)} />
                                    <InputError message={errors.document_drive_link} className="mt-2" />
                                </div>
                                <div>
                                    <InputLabel htmlFor="presentation_drive_link" value="Presentation Drive link" />
                                    <TextInput id="presentation_drive_link" className="mt-1 block w-full" value={data.presentation_drive_link} onChange={(e) => setData('presentation_drive_link', e.target.value)} />
                                    <InputError message={errors.presentation_drive_link} className="mt-2" />
                                </div>
                            </div>
                            <p className="rounded-md bg-amber-50 p-3 text-sm text-amber-800">
                                Pastikan akses Drive sudah diberikan kepada pembimbing dan admin departemen. Portal hanya menyimpan tautan, bukan file dokumen.
                            </p>
                        </div>
                    </SectionCard>

                    <div className="flex justify-end">
                        <PrimaryButton disabled={processing}>Submit registration</PrimaryButton>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
