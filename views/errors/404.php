<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#176b3a" />
    <meta name="description" content="Halaman yang Anda cari tidak tersedia di StokKu." />
    <meta name="robots" content="noindex" />
    <title>404 | StokKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="/assets/css/style.css" />
    <link rel="icon" type="image/png" href="/assets/img/logo.png">
</head>

<body class="bg-canvas text-ink">
    <div class="grid min-h-[100dvh] grid-rows-[auto_1fr] overflow-visible bg-canvas lg:overflow-hidden">
        <header class="border-b border-border bg-surface">
            <div class="mx-auto flex min-h-[80px] w-full max-w-[1180px] items-center px-6 md:px-8 lg:px-16">
                <div class="inline-flex items-center gap-3" aria-label="StokKu">
                    <img src="/assets/img/logo.png" alt="Stokku" class="grid h-11 w-11 place-items-center rounded-xl bg-surface">
                    <span>
                        <span class="block text-base font-bold tracking-[-0.02em] text-ink">StokKu</span>
                        <span class="mt-0.5 block text-[11px] text-ink-muted">Inventori dalam satu tempat</span>
                    </span>
                </div>
            </div>
        </header>

        <main
            class="mx-auto grid w-full max-w-[1180px] grid-cols-1 content-center items-center gap-14 px-6 py-14 md:px-8 lg:grid-cols-[minmax(0,1fr)_minmax(20rem,0.72fr)] lg:gap-24 lg:px-16">
            <section class="py-10" aria-labelledby="error-title">
                <div class="mb-6 flex items-center gap-3 text-brand">
                    <span class="w-8 border-t border-brand" aria-hidden="true"></span>
                    <p class="text-[11px] font-bold tracking-[0.13em] uppercase">Halaman tidak tersedia</p>
                </div>
                <h1 id="error-title"
                    class="max-w-[42rem] text-[clamp(2.8rem,14vw,4.5rem)] leading-[0.98] font-bold tracking-[-0.065em] text-ink lg:text-[clamp(3rem,5vw,4.4rem)]">
                    Halaman tidak ditemukan.</h1>
                <p class="mt-7 max-w-lg text-sm leading-7 text-ink-secondary">Tautan mungkin sudah berubah atau halaman telah
                    dipindahkan. Kembali ke Dashboard untuk melanjutkan pengelolaan inventori.</p>
                <a class="mt-8 inline-flex min-h-[46px] items-center justify-center whitespace-nowrap rounded-xl bg-brand px-5 py-3 text-xs font-bold text-white shadow-[0_5px_14px_rgba(23,107,58,0.18)] transition hover:-translate-y-px hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand/20 active:translate-y-px"
                    href="/dashboard">Kembali ke Dashboard</a>
            </section>

            <aside
                class="flex flex-col justify-between gap-12 border-t border-border pt-12 lg:min-h-[27rem] lg:border-t-0 lg:border-l lg:py-6 lg:pl-[clamp(2rem,5vw,4.5rem)]"
                aria-label="Informasi kesalahan">
                <p class="-ml-[0.07em] select-none font-mono text-[clamp(7.5rem,38vw,11rem)] leading-[0.72] font-bold tracking-[-0.08em] text-[#d3e2d7] lg:text-[clamp(8.5rem,18vw,15rem)]"
                    aria-hidden="true">404</p>
                <div class="max-w-[18rem] border-t border-border pt-5">
                    <p class="text-xs font-bold text-ink">Data Anda tetap aman</p>
                    <p class="mt-2 text-xs leading-5 text-ink-muted">Kesalahan ini hanya berkaitan dengan alamat halaman dan tidak
                        mengubah data inventori.</p>
                </div>
            </aside>
        </main>
    </div>

    <script src="/assets/js/icons.js"></script>
    <script>
        document.querySelectorAll("[data-icon]").forEach((element) => {
            element.innerHTML = icon(element.dataset.icon, element.dataset.iconClass || "h-5 w-5");
        });
    </script>
</body>

</html>