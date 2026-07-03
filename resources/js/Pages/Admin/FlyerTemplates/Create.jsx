import Checkbox from '@/Components/Checkbox';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';

export default function Create() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        code: '',
        description: '',
        layout_config: '{\n  "format": "portrait",\n  "accent": "emerald"\n}',
        is_active: true,
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.flyer-templates.store'));
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">Create flyer template</h2>}
        >
            <Head title="Create flyer template" />

            <div className="py-8">
                <form onSubmit={submit} className="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
                    <div className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="space-y-4">
                            <div>
                                <InputLabel htmlFor="name" value="Name" />
                                <TextInput
                                    id="name"
                                    className="mt-1 block w-full"
                                    value={data.name}
                                    onChange={(e) => setData('name', e.target.value)}
                                />
                                <InputError message={errors.name} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="code" value="Code" />
                                <TextInput
                                    id="code"
                                    className="mt-1 block w-full"
                                    value={data.code}
                                    onChange={(e) => setData('code', e.target.value)}
                                />
                                <InputError message={errors.code} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="description" value="Description" />
                                <textarea
                                    id="description"
                                    className="mt-1 block min-h-24 w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    value={data.description}
                                    onChange={(e) => setData('description', e.target.value)}
                                />
                                <InputError message={errors.description} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="layout_config" value="Layout config JSON" />
                                <textarea
                                    id="layout_config"
                                    className="mt-1 block min-h-36 w-full rounded-md border-gray-300 font-mono text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    value={data.layout_config}
                                    onChange={(e) => setData('layout_config', e.target.value)}
                                />
                                <InputError message={errors.layout_config} className="mt-2" />
                            </div>

                            <label className="flex items-center gap-2 text-sm text-slate-700">
                                <Checkbox
                                    checked={data.is_active}
                                    onChange={(e) => setData('is_active', e.target.checked)}
                                />
                                Active template
                            </label>
                        </div>
                    </div>

                    <PrimaryButton disabled={processing}>Create template</PrimaryButton>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
