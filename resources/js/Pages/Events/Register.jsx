import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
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
            header={<h2 className="text-xl font-semibold text-slate-900">Register for {event.title}</h2>}
        >
            <Head title="Register seminar" />

            <div className="py-8">
                <form onSubmit={submit} className="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
                    <div className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="space-y-4">
                            <div>
                                <InputLabel htmlFor="title" value="Presentation title" />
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
                                <InputLabel htmlFor="abstract" value="Abstract" />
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
                                <InputLabel htmlFor="journal_url" value="Journal or article URL" />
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
                            <p className="text-sm text-amber-700">
                                Make sure Drive access is granted to supervisors and department admins.
                            </p>
                        </div>
                    </div>

                    <PrimaryButton disabled={processing}>Submit registration</PrimaryButton>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
