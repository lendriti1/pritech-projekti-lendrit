<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pritech Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-slate-800">
    <header class="border-b border-slate-100">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <span class="text-xl font-bold">Pritech Tracker</span>
            <div class="flex gap-3">
                <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Hyni</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Regjistrohu</a>
            </div>
        </div>
    </header>

    <section class="mx-auto max-w-6xl px-6 py-24 text-center">
        <h1 class="text-4xl md:text-5xl font-bold tracking-tight">Menaxho projektet dhe detyrat ne nje vend te vetem</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-600">Pritech Tracker ndihmon ekipet te organizojne projekte, te ndajne detyra, dhe te ndjekin progresin ne kohe reale.</p>
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-6 py-3 text-white font-medium hover:bg-indigo-700">Fillo Falas</a>
            <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 px-6 py-3 font-medium text-slate-700 hover:bg-slate-50">Hyni ne llogari</a>
        </div>
    </section>

    <section class="bg-slate-50 py-20">
        <div class="mx-auto max-w-6xl px-6">
            <h2 class="text-center text-3xl font-bold">Cka perfshin platforma</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="text-3xl">📁</div>
                    <h3 class="mt-4 font-semibold text-lg">Menaxhim Projektesh</h3>
                    <p class="mt-2 text-sm text-slate-600">Krijo dhe organizo projekte me afate, pershkrime, dhe anetare te caktuar.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="text-3xl">✅</div>
                    <h3 class="mt-4 font-semibold text-lg">Ndjekje Detyrash</h3>
                    <p class="mt-2 text-sm text-slate-600">Cakto detyra, ndiq statusin e tyre, dhe komuniko permes komenteve.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="text-3xl">👥</div>
                    <h3 class="mt-4 font-semibold text-lg">Bashkepunim Ekipi</h3>
                    <p class="mt-2 text-sm text-slate-600">Cakto disa anetare ne te njejten detyre dhe ndiq aktivitetin e tyre.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-100 py-8">
        <div class="mx-auto max-w-6xl px-6 text-center text-sm text-slate-500">
            © {{ date('Y') }} Pritech Tracker. Te gjitha te drejtat e rezervuara.
        </div>
    </footer>
</body>
</html>