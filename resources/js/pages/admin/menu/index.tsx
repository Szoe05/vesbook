import { Head, Link } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';

export default function MenuIndex() {
    const [items, setItems] = useState([]);

    useEffect(() => {
        fetch('/admin/menu')
            .then((r) => r.json())
            .then((data) => setItems(data.data || data));
    }, []);

    return (
        <>
            <Head title="Menu Management" />
            <div className="flex items-center justify-between py-4">
                <h1 className="text-2xl font-semibold">Menu</h1>
                <Link href="/admin/menu/create">
                    <Button>Tambah Menu</Button>
                </Link>
            </div>

            <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                {items.map((item: any) => (
                    <Card key={item.id} className="p-4">
                        <div className="flex gap-4">
                            {item.photo_url ? (
                                <img src={item.photo_url} className="h-24 w-24 rounded object-cover" alt={item.name} />
                            ) : (
                                <div className="h-24 w-24 rounded bg-gray-100" />
                            )}
                            <div className="flex flex-1 flex-col">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <div className="font-medium">{item.name}</div>
                                        <div className="text-sm text-muted-foreground">Rp {item.price}</div>
                                    </div>
                                    <div className={`rounded px-2 py-1 text-sm ${item.is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
                                        {item.is_available ? 'Tersedia' : 'Habis'}
                                    </div>
                                </div>
                                <p className="mt-2 text-sm text-muted-foreground">{item.description}</p>
                                <div className="mt-3 flex gap-2">
                                    <Link href={`/admin/menu/${item.id}/edit`} className="text-sm text-blue-600">Edit</Link>
                                </div>
                            </div>
                        </div>
                    </Card>
                ))}
            </div>
        </>
    );
}

MenuIndex.layout = {
    breadcrumbs: [
        { title: 'Menu', href: '/admin/menu' },
    ],
};
