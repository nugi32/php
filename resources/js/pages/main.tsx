
import { Head, Link } from "@inertiajs/react";
import { Button } from "@/components/ui/button";

interface Contact {
    id: number;
    name: string;
    email: string;
    created_at: string;
}

interface Props {
    contacts: Contact[];
}

export default function main({ contacts }: Props) {
    return (
        <>
            <Head title="main" />

            <div className="min-h-screen bg-[#FDFDFC] p-8 dark:bg-[#0a0a0a] text-white">

                <div className="mx-auto max-w-4xl">

                    <div className="flex items-center justify-between mb-8">
                        <h1 className="text-2xl font-bold">
                            Contact Data
                        </h1>

                        <Button asChild>
                            <Link href="/insert">
                                Add Contact
                            </Link>
                        </Button>
                    </div>

                    <div className="overflow-x-auto rounded-lg border border-gray-700">

                        <table className="w-full text-left">
                            <thead className="bg-gray-800">
                                <tr>
                                    <th className="p-4">ID</th>
                                    <th className="p-4">Name</th>
                                    <th className="p-4">Email</th>
                                    <th className="p-4">Created At</th>
                                </tr>
                            </thead>

                            <tbody>
                                {contacts.length > 0 ? (
                                    contacts.map((contact) => (
                                        <tr
                                            key={contact.id}
                                            className="border-t border-gray-700"
                                        >
                                            <td className="p-4">
                                                {contact.id}
                                            </td>

                                            <td className="p-4">
                                                {contact.name}
                                            </td>

                                            <td className="p-4">
                                                {contact.email}
                                            </td>

                                            <td className="p-4">
                                                {contact.created_at}
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td
                                            colSpan={4}
                                            className="p-8 text-center text-gray-400"
                                        >
                                            No contacts found.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>

                    </div>

                    <p className="mt-4 text-sm text-gray-400">
                        Total contacts: {contacts.length}
                    </p>

                </div>
            </div>
        </>
    );
}
