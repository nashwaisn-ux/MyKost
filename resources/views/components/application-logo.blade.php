{{--
    Logo mykost: ikon (public/images/logo.jpg) + tulisan.
    Untuk mengganti logo, timpa file public/images/logo.jpg (persegi, ~512px).

    Props:
      light    : true untuk latar gelap (sidebar, panel login) agar tulisan jadi putih
      iconOnly : true untuk menampilkan ikon saja
--}}
@props(['light' => false, 'iconOnly' => false])

<span {{ $attributes->class(['inline-flex items-center gap-2.5 font-bold tracking-tight select-none']) }}>
    <img src="{{ asset('images/logo.jpg') }}" alt="mykost"
         class="h-9 w-9 shrink-0 rounded-lg object-cover ring-1 ring-black/10">
    @unless ($iconOnly)
        <span @class(['text-xl', 'text-white' => $light, 'text-stone-900' => ! $light])>My<span
                @class(['text-brand-600' => ! $light, 'text-brand-200' => $light])>Kost</span></span>
    @endunless
</span>
