import EmptyState from '@/Components/EmptyState';

export default function ResponsiveTable({
    columns,
    rows,
    emptyTitle,
    emptyDescription,
}) {
    return (
        <div className="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
            <div className="overflow-x-auto">
                <table className="min-w-full divide-y divide-slate-200 text-sm">
                    <thead className="bg-slate-50">
                        <tr>
                            {columns.map((column) => (
                                <th
                                    key={column.key}
                                    className="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-700"
                                >
                                    {column.label}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    {rows.length > 0 && (
                        <tbody className="divide-y divide-slate-100 bg-white">
                            {rows.map((row) => (
                                <tr key={row.id} className="hover:bg-slate-50">
                                    {columns.map((column) => (
                                        <td
                                            key={column.key}
                                            className="max-w-sm px-4 py-3 align-top text-slate-700"
                                        >
                                            {column.render
                                                ? column.render(row[column.key], row)
                                                : row[column.key] || '-'}
                                        </td>
                                    ))}
                                </tr>
                            ))}
                        </tbody>
                    )}
                </table>
            </div>

            {rows.length === 0 && (
                <div className="p-5">
                    <EmptyState
                        title={emptyTitle}
                        description={emptyDescription}
                    />
                </div>
            )}
        </div>
    );
}
