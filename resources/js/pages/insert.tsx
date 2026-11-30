import { Button } from "@/components/ui/button"
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Head, Link, useForm } from "@inertiajs/react"

export default function insert() {

    const { data, setData, post, processing, errors } = useForm({
        name: "",
        email: "",
    });

    function handleSubmit(e: React.FormEvent) {
        e.preventDefault();

        post("/insert");
    }
    return (
        <>
            <div className="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 lg:justify-center lg:p-8 dark:bg-[#0a0a0a] text-white">
                <Head title="insert" />
                <Card className="w-full max-w-sm">
                    <CardHeader>
                        <CardTitle>Login to your account</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleSubmit}>
                            <div className="flex flex-col gap-6">

                                <div className="grid gap-2">
                                    <div className="flex items-center">
                                        <Label htmlFor="password">name</Label>
                                    </div>
                                    <Input id="name" value={data.name} onChange={(e) => setData("name", e.target.value)} required />
                                </div>

                                {errors.name && (
                                    <p className="text-red-500 text-sm">{errors.name}</p>
                                )}

                                <div className="grid gap-2">
                                    <Label htmlFor="email">Email</Label>
                                    <Input id="email" type="email" value={data.email} onChange={(e) => setData("email", e.target.value)} placeholder="m@example.com" required />
                                </div>

                                {errors.email && (
                                    <p className="text-red-500 text-sm">{errors.email}</p>
                                )}

                            </div>

                             <Button type="submit" variant="outline" className="w-full mt-5" disabled={processing}>
                            {processing ? "Saving..." : "Submit"}
                        </Button>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </>
    )
}