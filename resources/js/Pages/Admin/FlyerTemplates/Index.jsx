import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ templates = [] }) {
    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">Flyer templates</h2>}
        >
            <Head title="Flyer templates" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-4 flex justify-end">
                        <Link
                            href={route('admin.flyer-templates.create')}
                            className="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                        >
                            Create template
                        </Link>
                    </div>

                    <div className="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <table className="min-w-full divide-y divide-slate-200 text-sm">
                            <thead className="bg-slate-50 text-left text-slate-600">
                                <tr>
                                    <th className="px-4 py-3 font-semibold">Name</th>
                                    <th className="px-4 py-3 font-semibold">Code</th>
                                    <th className="px-4 py-3 font-semibold">Status</th>
                                    <th className="px-4 py-3 font-semibold">Creator</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {templates.map((template) => (
                                    <tr key={template.id}>
                                        <td className="px-4 py-3">
                                            <p className="font-semibold text-slate-950">{template.name}</p>
                                            <p className="mt-1 text-slate-600">{template.description || '-'}</p>
                                        </td>
                                        <td className="px-4 py-3 text-slate-600">{template.code}</td>
                                        <td className="px-4 py-3">
                                            <span className={`rounded-full px-3 py-1 text-xs font-semibold ${template.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'}`}>
                                                {template.is_active ? 'active' : 'inactive'}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-slate-600">{template.creator || '-'}</td>
                                    </tr>
                                ))}
                                {templates.length === 0 && (
                                    <tr>
                                        <td className="px-4 py-4 text-slate-600" colSpan="4">
                                            No flyer templates yet.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
