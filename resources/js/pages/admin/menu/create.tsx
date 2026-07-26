import { Head, useForm } from '@inertiajs/react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function MenuCreate() {
    const form = useForm({ name: '', description: '', price: '', photo: null, stock: '' });

    function submit(e: any) {
        e.preventDefault();
        const data = new FormData();
        data.append('name', form.data.name);
        data.append('description', form.data.description || '');
        data.append('price', form.data.price);
        if (form.data.photo) data.append('photo', form.data.photo);
        if (form.data.stock !== '') data.append('stock', form.data.stock);

        form.post('/admin/menu', { data });
    }

    return (
        <>
            <Head title="Tambah Menu" />
            <form onSubmit={submit} className="space-y-4">
                <div>
                    <Label>Nama</Label>
                    <Input value={form.data.name} onChange={(e: any) => form.setData('name', e.target.value)} />
                </div>
                <div>
                    <Label>Deskripsi</Label>
                    <textarea value={form.data.description} onChange={(e: any) => form.setData('description', e.target.value)} className="w-full rounded border p-2" />
                </div>
                <div>
                    <Label>Harga</Label>
                    <Input value={form.data.price} onChange={(e: any) => form.setData('price', e.target.value)} />
                </div>
                <div>
                    <Label>Foto</Label>
                    <input type="file" onChange={(e: any) => form.setData('photo', e.target.files[0])} />
                </div>
                <div>
                    <Label>Stock (opsional)</Label>
                    <Input value={form.data.stock} onChange={(e: any) => form.setData('stock', e.target.value)} />
                </div>
                <div>
                    <Button type="submit">{form.processing ? 'Menyimpan...' : 'Simpan'}</Button>
                </div>
            </form>
        </>
    );
}

MenuCreate.layout = {
    breadcrumbs: [
        { title: 'Menu', href: '/admin/menu' },
        { title: 'Tambah', href: '/admin/menu/create' },
    ],
};
