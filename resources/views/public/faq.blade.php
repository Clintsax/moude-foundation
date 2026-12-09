@extends('layouts.app')

@section('title', 'Frequently Asked Questions — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Frequently Asked Questions',
    'subtitle' => 'Answers to the questions we hear most often.',
    'image' => 'images/gallery/photo-08.jpg',
])

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'FAQ',
            'title' => 'Everything You Need',
            'accent' => 'to Know',
        ])

        <div class="space-y-4">
            @foreach([
                [
                    'What is Michael Onuigweude Foundation Inc.?',
                    'It is a charitable nonprofit organization being established to support vulnerable people and underserved communities through healthcare, education, basic-needs assistance and humanitarian programs.',
                ],
                [
                    'Where does the foundation operate?',
                    'The foundation has an international vision, with its operational activities focused on Nigeria and other African communities.',
                ],
                [
                    'How can I become a volunteer?',
                    'You can contact us through our website\'s volunteer registration form on the Get Involved page — we welcome volunteers from every country and background.',
                ],
                [
                    'Can organizations partner with the foundation?',
                    'Yes. We welcome discussions with organizations and individuals who share our charitable objectives, including corporate partnerships, program collaboration and community development initiatives.',
                ],
                [
                    'How can I support the foundation?',
                    'You can support our mission through volunteering, partnerships and, once our donation arrangements are established, financial contributions. You can also register a donation pledge through our donate form and we will share giving details with you directly.',
                ],
            ] as $i => [$q, $a])
                <details class="group bg-cream rounded-2xl overflow-hidden" data-reveal="up" data-reveal-delay="{{ $i * 60 }}" {{ $i === 0 ? 'open' : '' }}>
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none px-6 sm:px-8 py-5 sm:py-6 hover:bg-brand-soft/40 transition-colors [&::-webkit-details-marker]:hidden">
                        <span class="font-bold text-ink text-base sm:text-lg">{{ $q }}</span>
                        <span class="shrink-0 w-8 h-8 rounded-full bg-brand text-white flex items-center justify-center transition-transform duration-300 group-open:rotate-45">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </span>
                    </summary>
                    <div class="px-6 sm:px-8 pb-6 text-ink-soft leading-relaxed">
                        {{ $a }}
                    </div>
                </details>
            @endforeach
        </div>

        <div class="mt-14 bg-cream rounded-3xl p-8 sm:p-10 text-center" data-reveal="scale">
            <h3 class="text-xl sm:text-2xl font-extrabold text-ink">Still have a question?</h3>
            <p class="mt-2 text-ink-soft">We would love to hear from you — send us a message and we will respond personally.</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white font-bold text-sm uppercase tracking-wider px-8 py-4 rounded-full transition-all shadow-lift">
                Contact Us
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
