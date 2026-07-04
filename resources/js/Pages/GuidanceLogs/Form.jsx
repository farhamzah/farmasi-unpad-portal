import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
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
        <AuthenticatedLayout header={<h2 className="text-xl font-semibold text-slate-900">{isEdit ? 'Edit guidance log' : 'Create guidance log'}</h2>}>
            <Head title={isEdit ? 'Edit guidance log' : 'Create guidance log'} />

            <div className="py-8">
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    <form onSubmit={submit} className="space-y-6">
                        <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <InputLabel htmlFor="meeting_date" value="Meeting date" />
                                    <input id="meeting_date" type="date" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.meeting_date} onChange={(e) => setData('meeting_date', e.target.value)} />
                                    <InputError message={errors.meeting_date} className="mt-2" />
                                </div>
                                <div>
                                    <InputLabel htmlFor="meeting_mode" value="Meeting mode" />
                                    <select id="meeting_mode" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.meeting_mode} onChange={(e) => setData('meeting_mode', e.target.value)}>
                                        {(options.meetingModes ?? []).map((mode) => <option key={mode} value={mode}>{mode}</option>)}
                                    </select>
                                    <InputError message={errors.meeting_mode} className="mt-2" />
                                </div>
                            </div>
                            <div className="mt-4">
                                <InputLabel htmlFor="topic" value="Topic" />
                                <input id="topic" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.topic} onChange={(e) => setData('topic', e.target.value)} />
                                <InputError message={errors.topic} className="mt-2" />
                            </div>
                            <div className="mt-4">
                                <InputLabel htmlFor="summary" value="Summary" />
                                <textarea id="summary" rows="4" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.summary} onChange={(e) => setData('summary', e.target.value)} />
                                <InputError message={errors.summary} className="mt-2" />
                            </div>
                            <div className="mt-4">
                                <InputLabel htmlFor="supervisor_direction" value="Supervisor direction" />
                                <textarea id="supervisor_direction" rows="3" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.supervisor_direction} onChange={(e) => setData('supervisor_direction', e.target.value)} />
                            </div>
                            <div className="mt-4 grid gap-4 sm:grid-cols-[1fr_220px]">
                                <div>
                                    <InputLabel htmlFor="action_items" value="Action items" />
                                    <textarea id="action_items" rows="3" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.action_items} onChange={(e) => setData('action_items', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel htmlFor="deadline" value="Deadline" />
                                    <input id="deadline" type="date" className="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.deadline} onChange={(e) => setData('deadline', e.target.value)} />
                                    <InputError message={errors.deadline} className="mt-2" />
                                </div>
                            </div>
                        </section>

                        <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <div className="flex items-center justify-between gap-3">
                                <h3 className="text-base font-semibold text-slate-950">Google Drive document links</h3>
                                <button type="button" onClick={addLink} className="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700">Add link</button>
                            </div>
                            <p className="mt-2 text-sm text-amber-700">Make sure supervisors and department admins have access to each Drive link.</p>
                            <div className="mt-4 space-y-4">
                                {data.document_links.map((link, index) => (
                                    <div key={index} className="rounded-md border border-slate-200 p-4">
                                        <div className="grid gap-3 sm:grid-cols-2">
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Title" value={link.title} onChange={(e) => setLink(index, 'title', e.target.value)} />
                                            <select className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={link.document_type} onChange={(e) => setLink(index, 'document_type', e.target.value)}>
                                                {(options.documentTypes ?? []).map((type) => <option key={type} value={type}>{type}</option>)}
                                            </select>
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:col-span-2" placeholder="https://drive.google.com/..." value={link.drive_url} onChange={(e) => setLink(index, 'drive_url', e.target.value)} />
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Version label" value={link.version_label ?? ''} onChange={(e) => setLink(index, 'version_label', e.target.value)} />
                                            <input className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Notes" value={link.notes ?? ''} onChange={(e) => setLink(index, 'notes', e.target.value)} />
                                        </div>
                                        {data.document_links.length > 0 && (
                                            <button type="button" onClick={() => removeLink(index)} className="mt-3 text-sm font-semibold text-rose-700">Remove link</button>
                                        )}
                                    </div>
                                ))}
                                {data.document_links.length === 0 && (
                                    <p className="rounded-md bg-slate-50 p-3 text-sm text-slate-600">
                                        No document links added.
                                    </p>
                                )}
                            </div>
                            <InputError message={errors.document_links} className="mt-2" />
                        </section>

                        <div className="flex flex-wrap items-center gap-3">
                            <PrimaryButton disabled={processing}>{isEdit ? 'Save changes' : 'Save draft'}</PrimaryButton>
                            <Link href={route('guidance-logs.index')} className="text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</Link>
                        </div>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
