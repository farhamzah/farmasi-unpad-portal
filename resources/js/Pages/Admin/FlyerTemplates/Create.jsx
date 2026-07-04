import Checkbox from '@/Components/Checkbox';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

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
            header={
                <PageHeader
                    eyebrow="Template flyer"
                    title="Buat Template Flyer"
                    description="Simpan konfigurasi layout sederhana untuk preview flyer event."
                    actions={
                        <Link href={route('admin.flyer-templates.index')} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Kembali
                        </Link>
                    }
                />
            }
        >
            <Head title="Buat Template Flyer" />

            <div className="bg-slate-100 py-8">
                <form onSubmit={submit} className="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
                    <SectionCard
                        title="Informasi Template"
                        description="Gunakan nama dan kode yang mudah dikenali. Layout config tetap JSON ringan untuk fondasi awal."
                    >
                        <div className="space-y-4">
                            <div>
                                <InputLabel htmlFor="name" value="Nama template" />
                                <TextInput
                                    id="name"
                                    className="mt-1 block w-full"
                                    value={data.name}
                                    onChange={(e) => setData('name', e.target.value)}
                                />
                                <InputError message={errors.name} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="code" value="Kode unik" />
                                <TextInput
                                    id="code"
                                    className="mt-1 block w-full"
                                    value={data.code}
                                    onChange={(e) => setData('code', e.target.value)}
                                />
                                <InputError message={errors.code} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="description" value="Deskripsi" />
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
                                <p className="mt-2 text-xs leading-5 text-slate-500">
                                    Saat ini config dipakai sebagai metadata template. Preview flyer tetap dihasilkan dari data event.
                                </p>
                            </div>

                            <label className="flex items-center gap-2 text-sm text-slate-700">
                                <Checkbox
                                    checked={data.is_active}
                                    onChange={(e) => setData('is_active', e.target.checked)}
                                />
                                Template aktif
                            </label>
                        </div>
                    </SectionCard>

                    <PrimaryButton disabled={processing}>{processing ? 'Menyimpan...' : 'Simpan Template'}</PrimaryButton>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
